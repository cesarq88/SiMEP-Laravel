<?php

namespace App\Http\Controllers;

use App\Repositories\Interface\IUsuarioRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function __construct(
        private IUsuarioRepository $usuarios
    ) {
    }

    public function misProyectos(Request $request): View|RedirectResponse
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

        $proyectos = $this->usuarios->proyectos($usuarioId);

        return view('mis-proyectos', [
            'usuario' => $usuario,
            'proyectos' => $proyectos,
        ]);
    }
}