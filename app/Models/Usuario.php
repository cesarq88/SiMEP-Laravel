<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';

    public $timestamps = false;

    protected $hidden = [
        'password',
    ];

    public function getNombreCompleto(): string
    {
        return $this->nombre . ', ' . $this->apellido;
    }
}