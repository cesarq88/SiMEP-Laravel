<?php

namespace App\Repositories\Interface;

use App\Models\Usuario;

interface ILoginRepository
{
    public function userExist(string $user, string $pass): ?Usuario;
}