<?php

namespace App\Repositories;

use App\Models\Proyecto;
use App\Repositories\Interface\IProyectoRepository;

class ProyectoRepository implements IProyectoRepository
{
    public function read(int $id): ?Proyecto
    {
        return Proyecto::query()->find($id);
    }
}