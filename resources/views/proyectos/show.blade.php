<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <title>SiMEP</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <link rel="icon" href="{{ asset('images/fevicon.png') }}" type="image/png">
</head>

<body class="main-layout">
    @include('partials.header')

    @php
        $formatearTrimestre = static function ($valor): string {
            $codigo = (string) $valor;

            if (! preg_match('/^[1-4][0-9]{2}$/', $codigo)) {
                return 'Sin especificar';
            }

            $trimestre = (int) $codigo[0];
            $anio = 2000 + (int) substr($codigo, 1);

            return $trimestre . 'º trimestre de ' . $anio;
        };

        $cargaDisponible = Route::has('avances.crear') && (int) $tipoUsuario !== 6;
        $listadoDisponible = Route::has('avances.listado');
        $informesDisponibles = Route::has('informes.proyecto');
        $parametros = ['proyectoId' => $proyecto->id];
    @endphp

    <div class="contact">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage text_align_center">
                        <h2>{{ $proyecto->titulo }}</h2>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="titlepage text_align_center">
                        <a class="btn btn-primary" href="{{ route('mis-proyectos') }}">
                            Volver a Proyectos
                        </a>

                        @if ($cargaDisponible)
                            <a class="btn btn-primary" href="{{ route('avances.crear', $parametros) }}">
                                Carga de Avances
                            </a>
                        @else
                            <button type="button" class="btn btn-primary" disabled>
                                Carga de Avances
                            </button>
                        @endif

                        @if ($listadoDisponible)
                            <a class="btn btn-primary" href="{{ route('avances.listado', $parametros) }}">
                                Ver Avances cargados
                            </a>
                        @else
                            <button type="button" class="btn btn-primary" disabled>
                                Ver Avances cargados
                            </button>
                        @endif

                        @if ($informesDisponibles)
                            <a class="btn btn-primary" href="{{ route('informes.proyecto', $parametros) }}">
                                Ver Informes de Avance
                            </a>
                        @else
                            <button type="button" class="btn btn-primary" disabled>
                                Ver Informes de Avance
                            </button>
                        @endif
                    </div>
                </div>

                <div class="col-md-10 offset-md-1">
                    <div id="request" class="main_form">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="label">Objetivo General</label>
                                <p><strong>{{ $proyecto->objetivoGeneral }}</strong></p>
                            </div>

                            <div class="col-md-12">
                                <label class="label">Objetivos Específicos</label>
                                <div>
                                    <ul style="list-style-type: square;">
                                        @forelse ($objetivos as $objetivo)
                                            <li>{{ $objetivo->nombre }}</li>
                                        @empty
                                            <li>Sin objetivos específicos registrados.</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="label">Indicadores</label>
                                <div>
                                    <ul style="list-style-type: square;">
                                        @forelse ($indicadores as $indicador)
                                            <li>{{ $indicador->nombre }}</li>
                                        @empty
                                            <li>Sin indicadores registrados.</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="label">Actividades</label>

                                <div>
                                    @foreach ($objetivos as $objetivo)
                                        <h4>{{ $objetivo->nombre }}</h4>

                                        <ol>
                                            @forelse ($actividadesPorObjetivo->get($objetivo->id, collect()) as $actividad)
                                                @php
                                                    $estado = $actividad->ultimo_estado;
                                                    $finalizada = $estado === 'Finalizada';
                                                    $sinEstado = $estado === null || $estado === '';
                                                    $colorEstado = $finalizada
                                                        ? 'darkgreen'
                                                        : ($sinEstado ? 'red' : 'blue');
                                                @endphp

                                                <li>
                                                    <strong>{{ $actividad->nombre }}</strong>
                                                    [Tipo: {{ $actividad->tipo }}]
                                                    <br>

                                                    <p style="color: {{ $colorEstado }};">
                                                        Estado: {{ $sinEstado ? 'No informado' : $estado }}

                                                        @if (! $finalizada)
                                                            @if ($cargaDisponible)
                                                                <a class="send_btn2"
                                                                   href="{{ route('avances.crear', [
                                                                       'proyectoId' => $proyecto->id,
                                                                       'act' => $actividad->id,
                                                                   ]) }}">
                                                                    Cargar avance
                                                                </a>
                                                            @else
                                                                <button type="button" class="send_btn2" disabled>
                                                                    Cargar avance
                                                                </button>
                                                            @endif
                                                        @endif
                                                    </p>

                                                    Desde: {{ $formatearTrimestre($actividad->inicio2) }}
                                                    Hasta: {{ $formatearTrimestre($actividad->fin2) }}
                                                </li>
                                            @empty
                                                <li>Sin actividades registradas.</li>
                                            @endforelse
                                        </ol>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="label">Recursos Humanos</label>
                                <p>{{ $proyecto->recursosHumanos }}</p>
                            </div>

                            <div class="col-md-12">
                                <label class="label">Responsable</label>
                                <p>{{ $proyecto->responsable }}</p>
                            </div>

                            <div class="col-md-12">
                                <label class="label">Impacto</label>
                                <p>{{ $proyecto->impacto }}</p>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>