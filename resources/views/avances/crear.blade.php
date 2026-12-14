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

    @php
        $trimestre = static function ($valor): string {
            $codigo = (string) $valor;

            if (! preg_match('/^[1-4][0-9]{2}$/', $codigo)) {
                return 'Sin especificar';
            }

            return $codigo[0] . 'º trimestre de ' . (2000 + (int) substr($codigo, 1));
        };

        $textoAnterior = static function (string $campo): string {
            $valor = old($campo);

            return is_string($valor) ? $valor : '';
        };

        $marcadas = collect((array) old('act', []))
            ->filter(fn ($id) => is_scalar($id))
            ->map(fn ($id) => (string) $id)
            ->all();

        $parametros = ['proyectoId' => $proyecto->id];
        $rutaGuardar = $multiple ? 'avances.multiple.guardar' : 'avances.guardar';
        $aceptados = '.' . implode(',.', $extensiones);
    @endphp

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

                        @if ($errors->any())
                            <div class="alert alert-danger text-left" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <h3>
                            <br>
                            <strong>
                                @if ($multiple)
                                    Utilizar solo cuando una fuente de validación corresponde para varias actividades
                                @else
                                    Carga de avance por Actividades
                                @endif
                            </strong>
                        </h3>
                        <br>

                        <a class="btn btn-primary"
                           href="{{ route('proyectos.show', ['id' => $proyecto->id]) }}">
                            Volver al proyecto
                        </a>

                        @if ($multiple)
                            <a class="btn btn-primary" href="{{ route('avances.crear', $parametros) }}">
                                Cargar una actividad individual
                            </a>
                        @else
                            <a class="btn btn-primary" href="{{ route('avances.multiple.crear', $parametros) }}">
                                Cargar varias actividades juntas
                            </a>

                            @if (Route::has('informes.proyecto'))
                                <a class="btn btn-primary" href="{{ route('informes.proyecto', $parametros) }}">
                                    Ver Informes de Avance
                                </a>
                            @else
                                <button class="btn btn-primary" type="button" disabled>
                                    Ver Informes de Avance
                                </button>
                            @endif

                            <a class="btn btn-primary"
                               href="https://drive.google.com/file/d/1sZOy_44toI55ZY4FU8RDuZnIWN2PxwmD/view?usp=sharing">
                                Informe 2do Taller
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-md-10 offset-md-1">
                    @if ($actividades->isEmpty())
                        <div class="alert alert-info" role="alert">
                            Este proyecto no tiene actividades para informar.
                        </div>
                    @else
                        <form id="request" class="main_form" method="post"
                              action="{{ route($rutaGuardar, $parametros) }}"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-12">
                                    @if ($multiple)
                                        <fieldset>
                                            <legend class="label">Seleccione las actividades a informar (*)</legend>

                                            @foreach ($actividades as $actividad)
                                                <label>
                                                    <input type="checkbox" name="act[]"
                                                           value="{{ $actividad->id }}"
                                                           @checked(in_array((string) $actividad->id, $marcadas, true))>
                                                    {{ $actividad->nombre }}
                                                </label>
                                                <br>
                                            @endforeach
                                        </fieldset>
                                    @else
                                        <label class="label" for="actividad">Seleccione una actividad (*)</label>

                                        <select class="form-control" name="actividad" id="actividad" required>
                                            @foreach ($actividades as $actividad)
                                                <option value="{{ $actividad->id }}"
                                                        data-inicio="{{ $trimestre($actividad->inicio2) }}"
                                                        data-fin="{{ $trimestre($actividad->fin2) }}"
                                                        @selected((string) $actividadElegida === (string) $actividad->id)>
                                                    {{ $actividad->nombre }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <div class="form-group">
                                            <label for="cronograma-inicio">Fecha de inicio según cronograma</label>
                                            <input class="form-control" id="cronograma-inicio" type="text" readonly>

                                            <label for="cronograma-fin">Fecha de finalización según cronograma</label>
                                            <input class="form-control" id="cronograma-fin" type="text" readonly>
                                        </div>
                                    @endif

                                    <label class="label" for="est">
                                        {{ $multiple ? 'Estado de las Actividades' : 'Estado de la Actividad' }} (*)
                                    </label>

                                    <select class="form-control" name="est" id="est" required>
                                        @foreach ($estados as $estado)
                                            <option value="{{ $estado }}"
                                                    @selected(old('est', 'En ejecución') === $estado)>
                                                {{ $estado }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <label class="label" for="obs">Observaciones (opcional)</label>
                                    <textarea class="login" name="obs" id="obs"
                                              placeholder="Puede agregar más información sobre el estado de la actividad">{{ $textoAnterior('obs') }}</textarea>

                                    <div class="form-group">
                                        <label for="inicio">Fecha de inicio</label>
                                        <input class="form-control" type="date" id="inicio" name="inicio"
                                               value="{{ $textoAnterior('inicio') }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="fin">Fecha de finalización</label>
                                        <input class="form-control" type="date" id="fin" name="fin"
                                               value="{{ $textoAnterior('fin') }}">
                                    </div>

                                    <div class="form-group">
                                        <label class="label" for="just">Justificación (*)</label>
                                        <textarea class="login" name="just" id="just"
                                                  placeholder="Justificación de por qué no fue realizada la actividad">{{ $textoAnterior('just') }}</textarea>
                                    </div>

                                    <label class="label" for="fuenteV">
                                        Fuente de verificación ({{ implode(', ', $extensiones) }})
                                        <span id="marca-archivo">(*)</span>
                                    </label>
                                    <input class="form-control" type="file" id="fuenteV" name="fuenteV"
                                           accept="{{ $aceptados }}">
                                </div>

                                <div class="col-md-12">
                                    <label class="label label-danger">(*) Datos requeridos</label>
                                </div>

                                <div class="col-md-12">
                                    <button class="send_btn" type="submit">Informar</button>
                                    <br><br>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    @if ($actividades->isNotEmpty())
        <script>
            const actividad = document.getElementById('actividad');
            const estado = document.getElementById('est');
            const inicio = document.getElementById('inicio');
            const fin = document.getElementById('fin');
            const justificacion = document.getElementById('just');
            const archivo = document.getElementById('fuenteV');

            if (actividad) {
                function mostrarCronograma() {
                    const opcion = actividad.selectedOptions[0];

                    document.getElementById('cronograma-inicio').value = opcion.dataset.inicio;
                    document.getElementById('cronograma-fin').value = opcion.dataset.fin;
                }

                actividad.addEventListener('change', mostrarCronograma);
                mostrarCronograma();
            }

            function mostrarCampo(campo, visible) {
                campo.closest('.form-group').hidden = !visible;
                campo.disabled = !visible;
            }

            function actualizarEstado() {
                const finalizada = estado.value === 'Finalizada';
                const noRealizada = estado.value === 'No realizada';

                mostrarCampo(inicio, estado.value === 'En ejecución' || finalizada);
                mostrarCampo(fin, finalizada);
                mostrarCampo(justificacion, noRealizada);

                justificacion.required = noRealizada;
                archivo.required = !noRealizada;
                document.getElementById('marca-archivo').hidden = noRealizada;
                fin.min = finalizada ? inicio.value : '';
            }

            estado.addEventListener('change', actualizarEstado);
            inicio.addEventListener('input', actualizarEstado);
            actualizarEstado();
        </script>
    @endif
</body>
</html>