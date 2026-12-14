<?php

namespace App\Repositories;

use App\Models\Avance;
use App\Repositories\Interface\IAvanceRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AvanceRepository implements IAvanceRepository
{
    public function read(int $id): ?Avance
    {
        return Avance::query()
            ->where('activo', 1)
            ->find($id);
    }

    public function readXActividad(int $actividadId): ?Avance
    {
        return Avance::query()
            ->where('actividad', $actividadId)
            ->where('activo', 1)
            ->first();
    }

    public function readXProyecto(int $proyectoId): Collection
    {
        return Avance::query()
            ->where('proyecto', $proyectoId)
            ->where('activo', 1)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();
    }

    public function create(Avance $avance): bool
    {
        if ($avance->exists) {
            return false;
        }

        return $avance->save();
    }

    public function crearCarga(array $avances): void
    {
        DB::transaction(function () use ($avances) {
            foreach ($avances as $avance) {
                if (! $this->create($avance)) {
                    throw new RuntimeException(
                        'No se pudo registrar una de las actividades.'
                    );
                }
            }
        });
    }

    public function update(Avance $avance): bool
    {
        if (! $avance->exists) {
            return false;
        }

        return $avance->save();
    }

    public function delete(int $id): bool
    {
        Avance::query()
            ->whereKey($id)
            ->update(['activo' => 0]);

        return true;
    }

    public function eliminarDeProyecto(int $proyectoId, int $avanceId): bool
    {
        $filasModificadas = Avance::query()
            ->whereKey($avanceId)
            ->where('proyecto', $proyectoId)
            ->where('activo', 1)
            ->update(['activo' => 0]);

        return $filasModificadas === 1;
    }
}