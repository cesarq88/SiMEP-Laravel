<?php

namespace App\Repositories\Interface;

use App\Models\Proyecto;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;

interface IUsuarioRepository
{
    public function read(int $id): ?Usuario;

    /** @return Collection<int, Proyecto> */
    public function proyectos(int $usuarioId): Collection;
}