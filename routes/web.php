<?php

use App\Http\Controllers\AvanceController;
use App\Http\Controllers\HistorialAvanceController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');

Route::get('/login', [LoginController::class, 'mostrar'])
    ->name('login');

Route::post('/login', [LoginController::class, 'ingresar'])
    ->middleware('throttle:6,1')
    ->name('login.ingresar');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get('/mis-proyectos', [UsuarioController::class, 'misProyectos'])
    ->name('mis-proyectos');

Route::get('/proyectos/{id}', [ProyectoController::class, 'mostrar'])
    ->whereNumber('id')
    ->name('proyectos.show');

Route::get('/proyectos/{proyectoId}/informes', [InformeController::class, 'porProyecto'])
    ->whereNumber('proyectoId')
    ->name('informes.proyecto');

Route::prefix('proyectos/{proyectoId}/avances')
    ->whereNumber('proyectoId')
    ->group(function () {
        Route::get('/', [AvanceController::class, 'crear'])
            ->name('avances.crear');

        Route::post('/', [AvanceController::class, 'guardar'])
            ->name('avances.guardar');

        Route::get('/multiple', [AvanceController::class, 'crearMultiple'])
            ->name('avances.multiple.crear');

        Route::post('/multiple', [AvanceController::class, 'guardarMultiple'])
            ->name('avances.multiple.guardar');

        Route::get('/cargados', [HistorialAvanceController::class, 'listado'])
            ->name('avances.listado');

        Route::get('/{avanceId}/archivo', [HistorialAvanceController::class, 'descargar'])
            ->whereNumber('avanceId')
            ->name('avances.archivo');

        Route::delete('/{avanceId}', [HistorialAvanceController::class, 'eliminar'])
            ->whereNumber('avanceId')
            ->name('avances.eliminar');
    });