<?php

namespace App\Repositories;

use App\Models\Actividad;
use App\Models\Avance;
use App\Repositories\Interface\IActividadRepository;
use Illuminate\Database\Eloquent\Collection;

class ActividadRepository implements IActividadRepository
{
    public function read(int $id): ?Actividad
    {
        return Actividad::query()->find($id);
    }

    public function actividadesXProyecto(int $proyectoId): Collection
    {
        return Actividad::query()
            ->where('proyecto', $proyectoId)
            ->get(['nombre']);
    }

    public function actividadesXProyecto_A(int $proyectoId): Collection
    {
        return Actividad::query()
            ->where('proyecto', $proyectoId)
            ->get();
    }

    public function actividadesXObjetivoEspecifico(int $objetivoId): Collection
    {
        return Actividad::query()
            ->where('objetivoEspecifico', $objetivoId)
            ->get([
                'nombre',
                'inicio',
                'fin',
                'inicio2',
                'fin2',
                'id',
                'tipo',
            ]);
    }

    public function estado(int $actividadId): ?string
    {
        return Avance::query()
            ->where('actividad', $actividadId)
            ->orderByDesc('id')
            ->value('estado');
    }

    public function actividadesConEstadoXProyecto(int $proyectoId): Collection
    {
        $ultimoEstado = Avance::query()
            ->select('estado')
            ->whereColumn(
                'grados_avance.actividad',
                'actividades.id'
            )
            ->orderByDesc('grados_avance.id')
            ->limit(1);

        return Actividad::query()
            ->where('proyecto', $proyectoId)
            ->addSelect([
                'ultimo_estado' => $ultimoEstado,
            ])
            ->orderBy('id')
            ->get();
    }
}