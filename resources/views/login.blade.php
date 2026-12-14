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
        rel="icon"
        href="{{ asset('images/fevicon.png') }}"
        type="image/gif"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/font-awesome.min.css') }}"
    >
</head>

<body class="main-layout">

    @include('partials.header')

    <div class="contact">
        <div class="container">

            @if (session()->has('id'))

                <div class="row">
                    <div class="col-md-12">
                        <div class="titlepage text_align_center">
                            <h2>
                                Sesión iniciada
                            </h2>
                        </div>
                    </div>

                    <div class="col-md-10 offset-md-1">

                        <<div class="alert alert-success">
                            Usuario:
                            <strong>{{ session('usuario') }}</strong>
                        </div>

                        <div class="text-center">

                            <a
                                href="{{ route('mis-proyectos') }}"
                                class="btn btn-primary"
                            >
                                Ver mis proyectos
                            </a>
                        
                            <br><br>
                        
                        </div>

                        <form
                            action="{{ route('logout') }}"
                            method="POST"
                            class="main_form"
                        >
                            @csrf

                            <button
                                class="send_btn"
                                type="submit"
                            >
                                Cerrar sesión
                            </button>

                            <br><br>
                        </form>

                    </div>
                </div>

            @else

                <div class="row">
                    <div class="col-md-12">
                        <div class="titlepage text_align_center">
                            <h2>
                                Ingrese sus datos de
                                <span class="blue_light">Acceso</span>
                            </h2>
                        </div>
                    </div>

                    <div class="col-md-10 offset-md-1">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <p class="mb-0">{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form
                            id="request"
                            class="main_form"
                            action="{{ route('login.ingresar') }}"
                            method="POST"
                        >
                            @csrf

                            <div class="row">

                                <div class="col-md-12">
                                    <input
                                        class="login"
                                        placeholder="Usuario"
                                        type="text"
                                        name="user"
                                        id="user"
                                        value="{{ old('user') }}"
                                        autocomplete="username"
                                        required
                                    >

                                    <br><br>
                                </div>

                                <div class="col-md-12">
                                    <input
                                        class="login"
                                        placeholder="Contraseña"
                                        type="password"
                                        name="pass"
                                        id="pass"
                                        autocomplete="current-password"
                                        required
                                    >
                                </div>

                                <div class="col-md-12">
                                    <button
                                        class="send_btn"
                                        type="submit"
                                    >
                                        Ingresar
                                    </button>

                                    <br><br>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            @endif

        </div>
    </div>

    @include('partials.footer')

    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('js/custom.js') }}"></script>

</body>
</html>