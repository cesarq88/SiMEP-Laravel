<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Usuario;
use App\Repositories\Interface\IActividadRepository;
use App\Repositories\Interface\IAvanceRepository;
use App\Repositories\Interface\IUsuarioRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistorialAvanceController extends Controller
{
    public function __construct(
        private IAvanceRepository $avances,
        private IActividadRepository $actividades,
        private IUsuarioRepository $usuarios
    ) {
    }

    /**
     * @return array{0: Proyecto, 1: Usuario}|RedirectResponse
     */
    private function accesoAlProyecto(
        Request $request,
        int $proyectoId
    ): array|RedirectResponse {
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

        return [$proyecto, $usuario];
    }

    private function rutaAdjunto(int $proyectoId, string $nombre): ?string
    {
        // La columna contiene un nombre de archivo, nunca una ruta enviada por el navegador.
        if (
            trim($nombre) === ''
            || $nombre === '.'
            || $nombre === '..'
            || strpbrk($nombre, "/\\:") !== false
            || preg_match('/[\x00-\x1F\x7F]/', $nombre)
        ) {
            return null;
        }

        return "fuenteValidacion/{$proyectoId}/{$nombre}";
    }

    public function listado(
        Request $request,
        int $proyectoId
    ): View|RedirectResponse {
        $acceso = $this->accesoAlProyecto($request, $proyectoId);

        if ($acceso instanceof RedirectResponse) {
            return $acceso;
        }

        [$proyecto, $usuario] = $acceso;

        $nombres = $this->actividades
            ->actividadesXProyecto_A($proyectoId)
            ->pluck('nombre', 'id');

        $avances = $this->avances->readXProyecto($proyectoId);

        // Una carga múltiple puede compartir la misma fuente entre varias filas.
        $disponibles = [];

        foreach ($avances as $avance) {
            $nombre = (string) $avance->fuenteValidacion;

            if ($nombre === '' || array_key_exists($nombre, $disponibles)) {
                continue;
            }

            $ruta = $this->rutaAdjunto($proyectoId, $nombre);

            $disponibles[$nombre] = $ruta !== null
                && Storage::disk('local')->fileExists($ruta);
        }

        return view('avances.listado', [
            'proyecto' => $proyecto,
            'avances' => $avances,
            'nombres' => $nombres,
            'disponibles' => $disponibles,
            'puedeModificar' => (int) $usuario->tipo !== 6,
        ]);
    }

    public function descargar(
        Request $request,
        int $proyectoId,
        int $avanceId
    ): StreamedResponse|RedirectResponse {
        $acceso = $this->accesoAlProyecto($request, $proyectoId);

        if ($acceso instanceof RedirectResponse) {
            return $acceso;
        }

        $avance = $this->avances->read($avanceId);

        abort_if(
            $avance === null || (int) $avance->proyecto !== $proyectoId,
            404
        );

        $nombre = (string) $avance->fuenteValidacion;
        $ruta = $this->rutaAdjunto($proyectoId, $nombre);

        abort_if($ruta === null, 404);

        $disco = Storage::disk('local');

        abort_unless($disco->fileExists($ruta), 404);

        return $disco->download($ruta, $nombre);
    }

    public function eliminar(
        Request $request,
        int $proyectoId,
        int $avanceId
    ): RedirectResponse {
        $acceso = $this->accesoAlProyecto($request, $proyectoId);

        if ($acceso instanceof RedirectResponse) {
            return $acceso;
        }

        [, $usuario] = $acceso;

        abort_if((int) $usuario->tipo === 6, 403, 'Acción no permitida.');

        $eliminado = $this->avances->eliminarDeProyecto($proyectoId, $avanceId);

        abort_unless($eliminado, 404);

        return redirect()
            ->route('avances.listado', ['proyectoId' => $proyectoId])
            ->with('exito', 'Avance eliminado con éxito');
    }
}