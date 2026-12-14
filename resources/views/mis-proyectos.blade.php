<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1"
    >

    <title>SiMEP</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/bootstrap.min.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/responsive.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/font-awesome.min.css') }}"
    >

    <link
        rel="icon"
        href="{{ asset('images/fevicon.png') }}"
        type="image/gif"
    >
</head>

<body class="main-layout">

    @include('partials.header')

    <div class="guarantee">
        <div class="container">

            <div class="row">
                <div class="col-md-12">

                    <div class="titlepage text_align_center">

                        <h2>
                            Bienvenido

                            <span class="blue_light">
                                {{ $usuario->getNombreCompleto() }}
                            </span>
                        </h2>

                        <br>

                        <form
                            action="{{ route('logout') }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-warning"
                            >
                                Salir
                            </button>
                        </form>

                        <br>

                        <p>
                            Eres responsable de los siguientes proyectos
                        </p>

                    </div>

                </div>
            </div>

            <div class="row">

                @forelse ($proyectos as $proyecto)

                    <div class="col-lg-3 col-md-6">

                        <div
                            id="ho_co"
                            class="guarantee-box_main"
                        >

                            <div class="guarantee-box text_align_center">

                                <i>
                                    @if (Route::has('proyectos.show'))

                                        <a href="{{ route('proyectos.show', ['id' => $proyecto->id]) }}">
                                            <img
                                                src="{{ asset('images/proyectos.png') }}"
                                                width="150"
                                                alt="Proyecto"
                                            >
                                        </a>

                                    @else

                                        <img
                                            src="{{ asset('images/proyectos.png') }}"
                                            width="150"
                                            alt="Proyecto"
                                        >

                                    @endif
                                </i>

                                <h3>
                                    @if (Route::has('proyectos.show'))

                                        <a href="{{ route('proyectos.show', ['id' => $proyecto->id]) }}">
                                            {{ $proyecto->titulo }}
                                        </a>

                                    @else

                                        {{ $proyecto->titulo }}

                                    @endif
                                </h3>

                            </div>

                            @if (Route::has('proyectos.show'))

                                <a
                                    class="read_more"
                                    href="{{ route('proyectos.show', ['id' => $proyecto->id]) }}"
                                >
                                    Ver más
                                </a>

                            @else

                                <span
                                    class="read_more"
                                    title="Detalle pendiente de implementación"
                                    aria-disabled="true"
                                >
                                    Ver más
                                </span>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="col-md-12">
                        <div class="alert alert-info text-center">
                            No tenés proyectos asignados.
                        </div>
                    </div>

                @endforelse

            </div>

        </div>
    </div>

    @include('partials.footer')

    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('js/custom.js') }}"></script>

</body>
</html>