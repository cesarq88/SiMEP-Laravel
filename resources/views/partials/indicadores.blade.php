@php
    $tarjetas = [
        ['titulo' => 'Programas',      'descripcion' => '8 programas',                  'imagen' => 'programas.png'],
        ['titulo' => 'Proyectos',      'descripcion' => '59 Proyectos',                 'imagen' => 'proyectos.png'],
        ['titulo' => 'Actividades',    'descripcion' => '673 actividades planificadas', 'imagen' => 'actividades.png'],
        ['titulo' => 'Participantes',  'descripcion' => '+600 Participantes',           'imagen' => 'participantes.png'],
    ];
@endphp

<div class="guarantee">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="titlepage text_align_center">
                    <h2>
                        Sistema de
                        <span class="blue_light">Monitoreo y Evaluación Permanente</span>
                    </h2>

                    <p>
                        Herramienta de monitoreo de la Planificación Estratégica
                        Participativa de la Facultad de Ciencias Agropecuarias
                        de la Universidad Nacional de Córdoba
                    </p>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($tarjetas as $tarjeta)
                <div class="col-lg-3 col-md-6">
                    <div class="guarantee-box_main">
                        <div class="guarantee-box text_align_center">
                            <img src="{{ asset('images/' . $tarjeta['imagen']) }}" alt="">
                            <h3>{{ $tarjeta['titulo'] }}</h3>
                            <p>{{ $tarjeta['descripcion'] }}</p>
                        </div>

                        <a class="read_more" href="{{ route('inicio') }}">Ver más</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>


