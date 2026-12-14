<?php

namespace App\Http\Controllers;

use App\Repositories\Interface\ILoginRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(
        private ILoginRepository $login
    ) {
    }

    public function mostrar(): View
    {
        return view('login');
    }

    public function ingresar(Request $request): RedirectResponse
    {
        if ($request->session()->has('id')) {
            return redirect()->route('mis-proyectos');
        }

        $user = $request->input('user');
        $pass = $request->input('pass');

        if (! is_string($user) || ! is_string($pass)) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Ingresá el usuario y la contraseña.',
                ]);
        }

        $user = trim($user);
        $pass = trim($pass);

        if ($user === '' || $pass === '') {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Ingresá el usuario y la contraseña.',
                ])
                ->withInput([
                    'user' => $user,
                ]);
        }

        $usuario = $this->login->userExist($user, $pass);

        if (
            $usuario === null
            || ! in_array((int) $usuario->tipo, [1, 5, 6], true)
        ) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'No se pudo iniciar sesión con esos datos.',
                ])
                ->withInput([
                    'user' => $user,
                ]);
        }

        $request->session()->regenerate();

        $request->session()->put([
            'usuario' => $usuario->username,
            'tipo' => (int) $usuario->tipo,
            'id' => (int) $usuario->id,
        ]);

        return redirect()->route('mis-proyectos');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}