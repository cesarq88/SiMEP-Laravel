<?php

namespace App\Repositories\Interface;

use App\Models\Indicador;
use Illuminate\Database\Eloquent\Collection;

interface IIndicadorRepository
{
    /** @return Collection<int, Indicador> */
    public function indicadores(int $proyectoId, int $objetivoId): Collection;

    /** @return Collection<int, Indicador> */
    public function indicadoresXProyecto(int $proyectoId): Collection;
}