@extends('layouts.app')

@section('title', 'Detalle de equipo')

@section('content')
    <h1>Detalle del equipo {{ $team->name }}</h1>

    @if ($team->logo)
        <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo de {{ $team->name }}" width="180">
    @else
        <p>Este equipo no tiene logo.</p>
    @endif

    <p>Ciudad: {{ $team->city }}</p>
    <p>Entrenador/a: {{ $team->coach }}</p>

    <hr>

    <h2>Campeonatos en los que participa</h2>

    @if ($team->championships->isEmpty())
        <p>Este equipo todavía no participa en ningún campeonato.</p>
    @else
        <ul>
            @foreach ($team->championships as $championship)
                <li>
                    <strong>{{ $championship->name }}</strong>
                    <p>Deporte: {{ $championship->sport }}</p>
                    <p>Lugar: {{ $championship->location }}</p>
                    <p>Posición: {{ $championship->pivot->position ?? 'Sin posición' }}</p>
                    <p>Estado: {{ $championship->pivot->status ?? 'Sin estado' }}</p>

                    <a href="{{ url('/championships/' . $championship->id) }}">
                        Ver campeonato
                    </a>
                </li>

                <hr>
            @endforeach
        </ul>
    @endif

    <a href="{{ url('/teams/' . $team->id . '/edit') }}">Editar equipo</a>
    <br>
    <a href="{{ url('/teams') }}">Volver al listado</a>
@endsection