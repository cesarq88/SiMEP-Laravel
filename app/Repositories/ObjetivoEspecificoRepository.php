<?php

namespace App\Repositories;

use App\Models\ObjetivoEspecifico;
use App\Repositories\Interface\IObjetivoEspecificoRepository;
use Illuminate\Database\Eloquent\Collection;

class ObjetivoEspecificoRepository implements IObjetivoEspecificoRepository
{
    public function objetivosEspecificos(int $proyectoId): Collection
    {
        return ObjetivoEspecifico::query()
            ->where('proyecto', $proyectoId)
            ->get(['nombre', 'id']);
    }
}