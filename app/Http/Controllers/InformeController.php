<?php

namespace App\Http\Controllers;

use App\Repositories\Interface\IInformeRepository;
use App\Repositories\Interface\IUsuarioRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InformeController extends Controller
{
    public function __construct(
        private IInformeRepository $informes,
        private IUsuarioRepository $usuarios
    ) {
    }

    public function porProyecto(
        Request $request,
        int $proyectoId
    ): View|RedirectResponse {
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

        return view('informes.index', [
            'proyecto' => $proyecto,
            'informes' => $this->informes->readXProyecto($proyectoId),
            'puedeCargarAvances' => (int) $usuario->tipo !== 6,
        ]);
    }
}