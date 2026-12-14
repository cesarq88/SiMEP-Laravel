<?php

namespace App\Repositories\Interface;

use App\Models\Actividad;
use Illuminate\Database\Eloquent\Collection;

interface IActividadRepository
{
    public function read(int $id): ?Actividad;

    /** @return Collection<int, Actividad> */
    public function actividadesXProyecto(int $proyectoId): Collection;

    /** @return Collection<int, Actividad> */
    public function actividadesXProyecto_A(int $proyectoId): Collection;

    /** @return Collection<int, Actividad> */
    public function actividadesXObjetivoEspecifico(int $objetivoId): Collection;

    public function estado(int $actividadId): ?string;
}