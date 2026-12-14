<?php

namespace App\Repositories;

use App\Models\Indicador;
use App\Repositories\Interface\IIndicadorRepository;
use Illuminate\Database\Eloquent\Collection;

class IndicadorRepository implements IIndicadorRepository
{
    public function indicadores(int $proyectoId, int $objetivoId): Collection
    {
        return Indicador::query()
            ->where('proyecto', $proyectoId)
            ->where('objetivoEspecifico', $objetivoId)
            ->get(['nombre']);
    }

    public function indicadoresXProyecto(int $proyectoId): Collection
    {
        return Indicador::query()
            ->where('proyecto', $proyectoId)
            ->get(['nombre']);
    }
}