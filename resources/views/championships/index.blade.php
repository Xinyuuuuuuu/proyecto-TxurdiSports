@extends('layouts.app')
@section('title', 'Indice de campeonatos')
@section('content')
    <h1>Indice de campeonatos</h1>

    <x-errors />

    <a href="{{ url('/championships/create') }}">Crear campeonato</a>

    @if ($championships->isEmpty())
        <p>No hay películas disponibles</p>
    @else
        @foreach ($championships as $championship)



            <article>
                <a href="{{ url('/championships/'.$championship->id) }}">
                    <h2>{{ $championship->name}}</h2>
                </a>

                <p>Deporte: {{ $championship->sport }}</p>

                <p>Fecha de inicio: {{ $championship->start_date }}</p>
                <p>Fecha fin: {{ $championship->end_date }}</p>
                <p>Lugar: {{ $championship->location }}</p>
                <p>Número de equipos inscritos: {{ $championship->teams->count() }}</p>

                <a href="{{ url('/championships/' . $championship->id . '/edit') }}">Editar campeonato</a>
                <br>
                <form action="{{ url('/championships/' . $championship->id . '/delete') }}" method="post">
                    @csrf
                    <button type="submit" onclick="return confirm('¿Seguro que quieres borrar este campeonato?')">
                        Borrar campeonato
                    </button>
                </form><br>
                
            </article>
        @endforeach

        {{ $championships->links() }}
    @endif

    <br>

    <a href="{{ url('/movies') }}">Volver al listado</a>
@endsection