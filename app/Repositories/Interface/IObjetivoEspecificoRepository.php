<?php

namespace App\Repositories\Interface;

use App\Models\ObjetivoEspecifico;
use Illuminate\Database\Eloquent\Collection;

interface IObjetivoEspecificoRepository
{
    /** @return Collection<int, ObjetivoEspecifico> */
    public function objetivosEspecificos(int $proyectoId): Collection;
}