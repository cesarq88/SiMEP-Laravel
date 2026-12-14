<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SiMEP</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <link rel="icon" href="{{ asset('images/fevicon.png') }}" type="image/png">
</head>

<body class="main-layout">
    @include('partials.header')

    <div class="contact">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage text_align_center">
                        <h2>{{ $proyecto->titulo }}</h2>

                        @if (session('exito'))
                            <div class="alert alert-success" role="alert">
                                {{ session('exito') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="titlepage text_align_center">
                        <a class="btn btn-primary"
                           href="{{ route('proyectos.show', ['id' => $proyecto->id]) }}">
                            Volver al proyecto
                        </a>

                        @if ($puedeModificar)
                            <a class="btn btn-primary"
                               href="{{ route('avances.crear', ['proyectoId' => $proyecto->id]) }}">
                                Carga de Avances
                            </a>
                        @endif

                        @if (Route::has('informes.proyecto'))
                            <a class="btn btn-primary"
                               href="{{ route('informes.proyecto', ['proyectoId' => $proyecto->id]) }}">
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
                                <p class="label">
                                    Cargas de avances realizadas
                                    @if ($puedeModificar)
                                        (ordenadas por fecha de carga)
                                    @endif
                                </p>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th scope="col">Fecha</th>
                                                <th scope="col">Actividad</th>
                                                <th scope="col">Estado</th>
                                                <th scope="col">Observaciones</th>
                                                <th scope="col">Fuente de Verif.</th>

                                                @if ($puedeModificar)
                                                    <th scope="col">Acción</th>
                                                @endif
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse ($avances as $avance)
                                                @php
                                                    $parametros = [
                                                        'proyectoId' => $proyecto->id,
                                                        'avanceId' => $avance->id,
                                                    ];

                                                    $archivo = (string) $avance->fuenteValidacion;
                                                @endphp

                                                <tr>
                                                    <td>{{ substr((string) $avance->fecha, 2, 8) }}</td>

                                                    <td>
                                                        {{ $nombres->get(
                                                            $avance->actividad,
                                                            'Actividad no encontrada (ID ' . $avance->actividad . ')'
                                                        ) }}
                                                    </td>

                                                    <td>{{ $avance->estado }}</td>

                                                    <td>
                                                        {{ $avance->observaciones }}

                                                        @if ($avance->estado === 'No realizada')
                                                            <br>
                                                            <strong>Justificación:</strong>
                                                            <br>
                                                            {{ $avance->justificacion }}
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if ($archivo === '')
                                                            —
                                                        @elseif ($disponibles[$archivo] ?? false)
                                                            <a href="{{ route('avances.archivo', $parametros) }}">
                                                                Archivo
                                                            </a>
                                                        @else
                                                            Archivo no disponible
                                                        @endif
                                                    </td>

                                                    @if ($puedeModificar)
                                                        <td>
                                                            <form method="post"
                                                                  action="{{ route('avances.eliminar', $parametros) }}"
                                                                  onsubmit="return confirm('¿Dar de baja este avance?')">
                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit"
                                                                        class="btn btn-link p-0"
                                                                        aria-label="Dar de baja el avance {{ $avance->id }}"
                                                                        title="Eliminar">
                                                                    <img src="{{ asset('images/delete.png') }}"
                                                                         width="30" alt="">
                                                                </button>
                                                            </form>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ $puedeModificar ? 6 : 5 }}">
                                                        No hay avances cargados para este proyecto.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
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