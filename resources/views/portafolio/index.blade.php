@extends('layouts.app')

@section('title', 'Portafolio - MiguelDev')

@section('content')
    
    {{-- Sección Perfil --}}
    @if($perfil)
        <section id="perfil">
            <h1>Hola mi nombre es {{ $perfil->nombre }}</h1>
            <p>{{ $perfil->bio }}</p>
        </section>
    @endif

    {{-- Sección Proyectos --}}
    <section id="proyectos">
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
    <section id="experiencias">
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
    <section id="skills">
        <h2>Habilidades</h2>
        <ul>
            @foreach($skills as $skill)
                <li>{{ $skill->nombre }}</li>
            @endforeach
        </ul>
    </section>
    

    <div class="relative w-full">
        <img src="{{ asset('storage/portafolio/portafolio_room.png') }}" alt="Mi escritorio" class="w-full">

        {{-- Librero → Proyectos --}}
        <a href="#proyectos"
           class="absolute hover:bg-white/10 transition cursor-pointer"
           style="top: 5%; left: 0%; width: 14%; height: 70%;">
        </a>

        {{-- Muro de cuadros → Skills --}}
        <a href="#skills"
           class="absolute hover:bg-white/10 transition cursor-pointer"
           style="top: 10%; left: 68%; width: 25%; height: 35%;">
        </a>

        {{-- Corcho → Experiencia --}}
        <a href="#experiencias"
           class="absolute hover:bg-white/10 transition cursor-pointer"
           style="top: 28%; left: 35%; width: 15%; height: 30%;">
        </a>

        {{-- Computador → Perfil --}}
        <a href="#perfil"
           class="absolute hover:bg-white/10 transition cursor-pointer"
           style="top: 35%; left: 51%; width: 30%; height: 30%;">
        </a>
    </div>

@endsection