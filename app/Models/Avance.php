<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avance extends Model
{
    protected $table = 'grados_avance';

    public $timestamps = false;

    protected $fillable = [
        'proyecto',
        'actividad',
        'fecha',
        'fuenteValidacion',
        'estado',
        'observaciones',
        'justificacion',
        'usuario',
        'inicio',
        'fin',
    ];
}