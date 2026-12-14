<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\Interface\IActividadRepository;
use App\Repositories\Interface\IAvanceRepository;
use App\Repositories\Interface\IIndicadorRepository;
use App\Repositories\Interface\IInformeRepository;
use App\Repositories\Interface\ILoginRepository;
use App\Repositories\Interface\IObjetivoEspecificoRepository;
use App\Repositories\Interface\IProyectoRepository;
use App\Repositories\Interface\IUsuarioRepository;

use App\Repositories\ActividadRepository;
use App\Repositories\AvanceRepository;
use App\Repositories\IndicadorRepository;
use App\Repositories\InformeRepository;
use App\Repositories\LoginRepository;
use App\Repositories\ObjetivoEspecificoRepository;
use App\Repositories\ProyectoRepository;
use App\Repositories\UsuarioRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            IAvanceRepository::class,
            AvanceRepository::class
        );

        $this->app->bind(
            IActividadRepository::class,
            ActividadRepository::class
        );

        $this->app->bind(
            IUsuarioRepository::class,
            UsuarioRepository::class
        );

        $this->app->bind(
            IProyectoRepository::class,
            ProyectoRepository::class
        );

        $this->app->bind(
            ILoginRepository::class,
            LoginRepository::class
        );

        $this->app->bind(
            IObjetivoEspecificoRepository::class,
            ObjetivoEspecificoRepository::class
        );

        $this->app->bind(
            IIndicadorRepository::class,
            IndicadorRepository::class
        );

        $this->app->bind(
            IInformeRepository::class,
            InformeRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}