<?php

namespace App\Repositories;

use App\Models\Proyecto;
use App\Models\Usuario;
use App\Repositories\Interface\IUsuarioRepository;
use Illuminate\Database\Eloquent\Collection;

class UsuarioRepository implements IUsuarioRepository
{
    public function read(int $id): ?Usuario
    {
        return Usuario::query()->find($id);
    }

    public function proyectos(int $usuarioId): Collection
    {
        return Proyecto::query()
            ->join(
                'usuario_x_proyecto',
                'usuario_x_proyecto.proyecto',
                '=',
                'proyectos.id'
            )
            ->where('usuario_x_proyecto.usuario', $usuarioId)
            ->get(['proyectos.id', 'proyectos.titulo']);
    }
}