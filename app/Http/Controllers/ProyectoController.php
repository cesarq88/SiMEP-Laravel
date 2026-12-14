<?php

namespace App\Http\Controllers;

use App\Repositories\Interface\IActividadRepository;
use App\Repositories\Interface\IIndicadorRepository;
use App\Repositories\Interface\IObjetivoEspecificoRepository;
use App\Repositories\Interface\IProyectoRepository;
use App\Repositories\Interface\IUsuarioRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProyectoController extends Controller
{
    public function __construct(
        private IProyectoRepository $proyectos,
        private IUsuarioRepository $usuarios,
        private IObjetivoEspecificoRepository $objetivos,
        private IIndicadorRepository $indicadores,
        private IActividadRepository $actividades
    ) {
    }

    public function mostrar(Request $request, int $id): View|RedirectResponse
    {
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

        $asignado = $this->usuarios
            ->proyectos($usuarioId)
            ->contains('id', $id);

        abort_unless($asignado, 404);

        $proyecto = $this->proyectos->read($id);

        abort_if($proyecto === null, 404);

        $objetivos = $this->objetivos
            ->objetivosEspecificos($id);

        $indicadores = $this->indicadores
            ->indicadoresXProyecto($id);

        $actividades = $this->actividades
            ->actividadesConEstadoXProyecto($id)
            ->groupBy('objetivoEspecifico');

        return view('proyectos.show', [
            'proyecto' => $proyecto,
            'objetivos' => $objetivos,
            'indicadores' => $indicadores,
            'actividadesPorObjetivo' => $actividades,
            'tipoUsuario' => (int) $usuario->tipo,
        ]);
    }
}