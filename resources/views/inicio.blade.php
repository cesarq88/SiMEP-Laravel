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

    @include('partials.indicadores')

    <div class="about">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage text_align_center">
                        <h2>Sobre el <span class="blue_light">SiMEP</span></h2>
                    </div>
                </div>

                <div class="col-md-10 offset-md-1">
                    <div class="about_img text_align_center">
                        <figure>
                            <img src="{{ asset('images/pep.webp') }}"
                                 alt="Planificación Estratégica Participativa">
                        </figure>
                        <p></p>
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