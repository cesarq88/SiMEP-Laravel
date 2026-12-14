<?php

namespace App\Repositories;

use App\Models\Informe;
use App\Repositories\Interface\IInformeRepository;
use Illuminate\Database\Eloquent\Collection;

class InformeRepository implements IInformeRepository
{
    public function read(int $id): ?Informe
    {
        return Informe::query()->find($id);
    }

    public function readXProyecto(int $proyectoId): Collection
    {
        return Informe::query()
            ->where('proyecto', $proyectoId)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();
    }

    public function create(Informe $informe): bool
    {
        if ($informe->exists) {
            return false;
        }

        return $informe->save();
    }

    public function update(Informe $informe): bool
    {
        if (! $informe->exists) {
            return false;
        }

        return $informe->save();
    }

    public function delete(int $id): bool
    {
        // La tabla informe_avance no posee la columna activo.
        // Se conserva el método sin realizar una baja física.
        return false;
    }
}