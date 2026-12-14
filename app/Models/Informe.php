<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Informe extends Model
{
    protected $table = 'informe_avance';

    public $timestamps = false;

    protected $fillable = [
        'proyecto',
        'informe',
    ];
}