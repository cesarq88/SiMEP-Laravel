<?php

namespace App\Repositories\Interface;

use App\Models\Proyecto;

interface IProyectoRepository
{
    public function read(int $id): ?Proyecto;
}