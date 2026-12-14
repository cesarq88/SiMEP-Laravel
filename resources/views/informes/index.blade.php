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
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="titlepage text_align_center">
                        <a class="btn btn-primary"
                           href="{{ route('proyectos.show', ['id' => $proyecto->id]) }}">
                            Volver al proyecto
                        </a>

                        @if ($puedeCargarAvances)
                            <a class="btn btn-primary"
                               href="{{ route('avances.crear', ['proyectoId' => $proyecto->id]) }}">
                                Carga de Avances
                            </a>
                        @endif

                        <a class="btn btn-primary"
                           aria-current="page"
                           href="{{ route('informes.proyecto', ['proyectoId' => $proyecto->id]) }}">
                            Ver Informes de Avance
                        </a>
                    </div>
                </div>

                <div class="col-md-10 offset-md-1">
                    <div id="request" class="main_form">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="label">Informe de avances de UEPEP</p>

                                @forelse ($informes as $informe)
                                    @if (! $loop->first)
                                        <hr>
                                    @endif

                                    <p style="white-space: pre-line;">{{ $informe->informe }}</p>
                                @empty
                                    <p>Este proyecto todavía no tiene informes de avance cargados.</p>
                                @endforelse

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