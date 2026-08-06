@extends('layouts.app')

@section('title', 'Portafolio - MiguelDev')

@section('content')
    
    {{-- Sección Perfil --}}
    @if($perfil)
        <section>
            <h1>Hola mi nombre es {{ $perfil->nombre }}</h1>
            <p>{{ $perfil->bio }}</p>
        </section>
    @endif

    {{-- Sección Proyectos --}}
    <section>
        <h2>Proyectos</h2>
        @foreach($proyectos as $proyecto)
            <div>
                <h3>{{ $proyecto->titulo }}</h3>
                <p>{{ $proyecto->descripcion }}</p>
                @if($proyecto->url)
                    <a href="{{ $proyecto->url }}" target="_blank">Ver proyecto</a>
                @endif
            </div>
        @endforeach
    </section>

    {{-- Sección Experiencia --}}
    <section>
        <h2>Experiencia</h2>
        @foreach($experiencias as $experiencia)
            <div>
                <h3>{{ $experiencia->puesto }} - {{ $experiencia->empresa }}</h3>
                <p>{{ $experiencia->fecha_inicio }} - {{ $experiencia->actual ? 'Actual' : $experiencia->fecha_fin }}</p>
                <p>{{ $experiencia->descripcion }}</p>
            </div>
        @endforeach
    </section>

    {{-- Sección Skills --}}
    <section>
        <h2>Habilidades</h2>
        <ul>
            @foreach($skills as $skill)
                <li>{{ $skill->nombre }}</li>
            @endforeach
        </ul>
    </section>
    

@endsection