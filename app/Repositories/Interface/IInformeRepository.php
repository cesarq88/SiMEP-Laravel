<?php

namespace App\Repositories\Interface;

use App\Models\Informe;
use Illuminate\Database\Eloquent\Collection;

interface IInformeRepository
{
    public function read(int $id): ?Informe;

    /** @return Collection<int, Informe> */
    public function readXProyecto(int $proyectoId): Collection;

    public function create(Informe $informe): bool;

    public function update(Informe $informe): bool;

    public function delete(int $id): bool;
}