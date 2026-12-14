<?php

namespace App\Repositories\Interface;

use App\Models\Avance;
use Illuminate\Database\Eloquent\Collection;

interface IAvanceRepository
{
    public function read(int $id): ?Avance;

    public function readXActividad(int $actividadId): ?Avance;

    /** @return Collection<int, Avance> */
    public function readXProyecto(int $proyectoId): Collection;

    public function create(Avance $avance): bool;

    /** @param list<Avance> $avances */
    public function crearCarga(array $avances): void;

    public function update(Avance $avance): bool;

    public function delete(int $id): bool;

    public function eliminarDeProyecto(int $proyectoId, int $avanceId): bool;
}