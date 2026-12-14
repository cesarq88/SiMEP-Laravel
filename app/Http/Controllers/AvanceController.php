<?php

namespace App\Http\Controllers;

use App\Models\Avance;
use App\Models\Proyecto;
use App\Repositories\Interface\IActividadRepository;
use App\Repositories\Interface\IAvanceRepository;
use App\Repositories\Interface\IUsuarioRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class AvanceController extends Controller
{
    private const ESTADOS = [
        'En ejecución',
        'Finalizada',
        'Continua',
        'No realizada',
    ];

    private const EXTENSIONES = 'jpg,jpeg,png,pdf,doc,docx,xls,xlsx,zip,rar';

    public function __construct(
        private IAvanceRepository $avances,
        private IActividadRepository $actividades,
        private IUsuarioRepository $usuarios
    ) {
    }

    public function crear(Request $request, int $proyectoId): View|RedirectResponse
    {
        return $this->formulario($request, $proyectoId, multiple: false);
    }

    public function crearMultiple(Request $request, int $proyectoId): View|RedirectResponse
    {
        return $this->formulario($request, $proyectoId, multiple: true);
    }

    public function guardar(Request $request, int $proyectoId): RedirectResponse
    {
        return $this->registrar($request, $proyectoId, multiple: false);
    }

    public function guardarMultiple(Request $request, int $proyectoId): RedirectResponse
    {
        return $this->registrar($request, $proyectoId, multiple: true);
    }

    private function proyectoParaCarga(
        Request $request,
        int $proyectoId
    ): Proyecto|RedirectResponse {
        if (! $request->session()->has(['usuario', 'id'])) {
            return redirect()->route('login');
        }

        $usuarioId = (int) $request->session()->get('id');
        $usuario = $this->usuarios->read($usuarioId);

        if ($usuario === null) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        $proyecto = $this->usuarios
            ->proyectos($usuarioId)
            ->firstWhere('id', $proyectoId);

        abort_if($proyecto === null, 404);
        abort_if((int) $usuario->tipo === 6, 403, 'Acción no permitida.');

        return $proyecto;
    }

    private function formulario(
        Request $request,
        int $proyectoId,
        bool $multiple
    ): View|RedirectResponse {
        $proyecto = $this->proyectoParaCarga($request, $proyectoId);

        if ($proyecto instanceof RedirectResponse) {
            return $proyecto;
        }

        $actividades = $this->actividades->actividadesXProyecto_A($proyectoId);

        // El detalle del proyecto usa ?act=ID para abrir la carga individual.
        $seleccion = $request->old('actividad', $request->query('act'));

        $actividadElegida = is_scalar($seleccion)
            ? $actividades->firstWhere('id', (string) $seleccion)
            : null;

        return view('avances.crear', [
            'proyecto' => $proyecto,
            'actividades' => $actividades,
            'actividadElegida' => $actividadElegida?->id,
            'multiple' => $multiple,
            'estados' => self::ESTADOS,
            'extensiones' => explode(',', self::EXTENSIONES),
        ]);
    }

    private function validarCarga(Request $request, bool $multiple): array
    {
        $estado = $request->input('est');
        $usaInicio = in_array($estado, ['En ejecución', 'Finalizada'], true);
        $usaFin = $estado === 'Finalizada';
        $noRealizada = $estado === 'No realizada';

        $reglasFin = [
            Rule::excludeIf(! $usaFin),
            'nullable',
            'date_format:Y-m-d',
        ];

        if ($usaFin && $request->filled('inicio')) {
            $reglasFin[] = 'after_or_equal:inicio';
        }

        $reglas = [
            'est' => ['bail', 'required', 'string', Rule::in(self::ESTADOS)],
            'obs' => ['nullable', 'string'],
            'inicio' => [
                Rule::excludeIf(! $usaInicio),
                'nullable',
                'date_format:Y-m-d',
            ],
            'fin' => $reglasFin,
            'just' => [
                Rule::excludeIf(! $noRealizada),
                'required',
                'string',
            ],
            'fuenteV' => [
                'bail',
                Rule::requiredIf(! $noRealizada),
                'nullable',
                'file',
                'extensions:' . self::EXTENSIONES,
                'mimes:' . self::EXTENSIONES,
            ],
        ];

        if ($multiple) {
            $reglas['act'] = ['bail', 'required', 'array', 'list', 'min:1'];
            $reglas['act.*'] = ['bail', 'required', 'integer', 'min:1', 'distinct'];
        } else {
            $reglas['actividad'] = ['bail', 'required', 'integer', 'min:1'];
        }

        return $request->validate($reglas, [
            'actividad.required' => 'Seleccioná una actividad.',
            'actividad.integer' => 'La actividad seleccionada es inválida.',
            'actividad.min' => 'La actividad seleccionada es inválida.',
            'act.required' => 'Seleccioná al menos una actividad.',
            'act.min' => 'Seleccioná al menos una actividad.',
            'act.array' => 'La selección de actividades es inválida.',
            'act.list' => 'La selección de actividades es inválida.',
            'act.*.required' => 'Hay una actividad vacía en la selección.',
            'act.*.integer' => 'Hay una actividad inválida en la selección.',
            'act.*.min' => 'Hay una actividad inválida en la selección.',
            'act.*.distinct' => 'Una actividad aparece más de una vez.',
            'est.required' => 'Seleccioná el estado de la actividad.',
            'est.in' => 'El estado seleccionado es inválido.',
            'inicio.date_format' => 'La fecha de inicio es inválida.',
            'fin.date_format' => 'La fecha de finalización es inválida.',
            'fin.after_or_equal' => 'La finalización debe ser igual o posterior al inicio.',
            'just.required' => 'Ingresá la justificación.',
            'fuenteV.required' => 'Adjuntá la fuente de verificación.',
            'fuenteV.uploaded' => 'El archivo no llegó completo. Revisá su tamaño.',
            'fuenteV.extensions' => 'La extensión del archivo no está permitida.',
            'fuenteV.mimes' => 'El contenido del archivo no corresponde a un formato permitido.',
        ]);
    }

    private function registrar(
        Request $request,
        int $proyectoId,
        bool $multiple
    ): RedirectResponse {
        $proyecto = $this->proyectoParaCarga($request, $proyectoId);

        if ($proyecto instanceof RedirectResponse) {
            return $proyecto;
        }

        $datos = $this->validarCarga($request, $multiple);

        $ids = $multiple
            ? array_map('intval', $datos['act'])
            : [(int) $datos['actividad']];

        $idsDelProyecto = $this->actividades
            ->actividadesXProyecto_A($proyectoId)
            ->modelKeys();

        if (array_diff($ids, $idsDelProyecto) !== []) {
            throw ValidationException::withMessages([
                ($multiple ? 'act' : 'actividad') =>
                    'La selección contiene una actividad que no pertenece al proyecto.',
            ]);
        }

        $rutaArchivo = null;
        $nombreArchivo = '';

        try {
            $archivo = $request->file('fuenteV');

            if ($archivo !== null) {
                $extension = strtolower($archivo->getClientOriginalExtension());
                $nombreArchivo = Str::uuid() . '.' . $extension;

                $rutaArchivo = $archivo->storeAs(
                    "fuenteValidacion/{$proyectoId}",
                    $nombreArchivo,
                    'local'
                );

                if ($rutaArchivo === false) {
                    throw new RuntimeException('No se pudo guardar el archivo.');
                }
            }

            $comunes = [
                'proyecto' => $proyectoId,
                'usuario' => (int) $request->session()->get('id'),
                'fecha' => now('America/Argentina/Cordoba')->toDateString(),
                'estado' => $datos['est'],
                'observaciones' => $datos['obs'] ?? '',
                'justificacion' => $datos['just'] ?? '',
                'inicio' => $datos['inicio'] ?? '',
                'fin' => $datos['fin'] ?? '',
                'fuenteValidacion' => $nombreArchivo,
            ];

            $filas = [];

            foreach ($ids as $actividadId) {
                $filas[] = new Avance($comunes + ['actividad' => $actividadId]);
            }

            $this->avances->crearCarga($filas);
        } catch (Throwable $error) {
            report($error);

            if (is_string($rutaArchivo)) {
                if (! Storage::disk('local')->delete($rutaArchivo)) {
                    report(new RuntimeException(
                        "No se pudo retirar el archivo de la carga fallida: {$rutaArchivo}"
                    ));
                }
            }

            return back()
                ->withInput($request->except('fuenteV'))
                ->withErrors([
                    'carga' => 'No se pudo registrar la carga. Si adjuntaste un archivo, volvé a seleccionarlo.',
                ]);
        }

        $mensaje = $multiple
            ? 'Carga registrada. Actividades informadas: ' . count($ids) . '.'
            : 'Avance registrado con éxito';

        // El original también vuelve al formulario individual tras la carga múltiple.
        return redirect()
            ->route('avances.crear', ['proyectoId' => $proyectoId])
            ->with('exito', $mensaje);
    }

    public function listado(int $proyectoId): View
    {
        abort_unless(app()->environment('local'), 404);

        $avances = $this->avances->readXProyecto($proyectoId);

        $nombresActividades = $this->actividades
            ->actividadesXProyecto_A($proyectoId)
            ->pluck('nombre', 'id');

        $filas = $avances->map(function ($avance) use ($nombresActividades) {
            return [
                'id' => $avance->id,
                'fecha' => substr((string) $avance->fecha, 2, 8),
                'actividad' => $nombresActividades->get(
                    $avance->actividad,
                    'Actividad no encontrada (ID ' . $avance->actividad . ')'
                ),
                'estado' => $avance->estado,
                'observaciones' => $avance->observaciones,
                'justificacion' => $avance->justificacion,
                'fuenteValidacion' => $avance->fuenteValidacion,
            ];
        });

        return view('avances.listado', [
            'proyectoId' => $proyectoId,
            'avances' => $filas,
        ]);
    }
}