<?php

namespace App\Repositories;

use App\Models\Usuario;
use App\Repositories\Interface\ILoginRepository;

class LoginRepository implements ILoginRepository
{
    public function userExist(string $user, string $pass): ?Usuario
    {
        if ($user === '' || $pass === '') {
            return null;
        }

        $usuarios = Usuario::query()
            ->where('username', '=', $user)
            ->limit(2)
            ->get([
                'id',
                'username',
                'password',
                'tipo',
            ]);

        if ($usuarios->count() !== 1) {
            return null;
        }

        $usuario = $usuarios->first();

        if (!hash_equals($usuario->password, $pass)) {
            return null;
        }

        unset($usuario->password);

        $usuario->syncOriginal();

        return $usuario;
    }
}