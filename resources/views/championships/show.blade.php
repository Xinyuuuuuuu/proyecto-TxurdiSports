@extends ('layouts.app')

@section('title', 'Detalles de campeonato')

@section('content')
    <h1>Detalles del campeonato {{ $championship->name }}</h1>
    <p>{{ $championship->sport }}</p>
    <p>Se juega del {{ $championship->start_date }} al {{ $championship->end_date }}, en {{ $championship->location }}</p>
    <p>Equipos inscritos: {{ $championship->teams->count() }}</p>



    @if ($championship->teams->isEmpty())
        <a href="{{ url('/championships/' . $championship->id . '/edit') }}">Empieza a añadir equipos!</a>

    @else
        <ul>
            @foreach ($championship->teams as $team)
                <li>
                    <strong>{{ $team->name }}</strong> - {{ $team->city }}
                    <p>Entrenador/a: {{ $team->coach }}</p>
                    <p>Posición: {{ $team->pivot->position ?? 'Sin posición' }}</p>
                </li>

                <hr>
            @endforeach
        </ul>

    @endif

    <a href="{{ url('/movies') }}">Volver al listado</a>

@endsection