@extends('layouts.app')

@section('title', 'Índice de equipos')

@section('content')
    <h1>Índice de equipos</h1>

    <x-errors />

    <a href="{{ url('/teams/create') }}">Crear equipo</a>
    <br><br>

    @if ($teams->isEmpty())
        <p>No hay equipos disponibles.</p>
    @else
        @foreach ($teams as $team)
            <article>
                <a href="{{ url('/teams/' . $team->id) }}">
                    <h2>{{ $team->name }}</h2>
                </a>

                @if ($team->logo)
                    <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo de {{ $team->name }}" width="120">
                @else
                    <p>Sin logo</p>
                @endif

                <p>Ciudad: {{ $team->city }}</p>
                <p>Entrenador/a: {{ $team->coach }}</p>
                <p>Campeonatos en los que participa: {{ $team->championships->count() }}</p>

                <a href="{{ url('/teams/' . $team->id . '/edit') }}">Editar equipo</a>

                <br><br>

                <form action="{{ url('/teams/' . $team->id . '/delete') }}" method="POST">
                    @csrf

                    <button type="submit" onclick="return confirm('¿Seguro que quieres borrar este equipo?')">
                        Borrar equipo
                    </button>
                </form>
            </article>

            <hr>
        @endforeach

        {{ $teams->links() }}
    @endif

    <br>

    <a href="{{ url('/championships') }}">Volver a campeonatos</a>
@endsection