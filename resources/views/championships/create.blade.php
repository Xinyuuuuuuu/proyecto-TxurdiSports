@extends('layouts.app')
@section('title', 'Crear campeonatos')
@section('content')
    <h1>Crear campeonato</h1>

    <x-errors title="Errores al crear campeonato" />

    <form action="{{ url('/championships') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nombre: </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
        </div>
        <div>
            <label for="sport">Deporte: </label>
            <input type="text" name="sport" id="sport" value="{{ old('sport') }}">
        </div>
        <div>
            <label for="start_date">Fecha inicio: </label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}">
        </div>
        <div>
            <label for="end_date">Fecha fin: </label>
            <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}">
        </div>
        <div>
            <label for="location">Lugar: </label>
            <input type="text" name="location" id="location" value="{{ old('location') }}">
        </div>

        <hr>

        <div>
            <label for="team_id">Equipo:</label>

            <select name="team_id" id="team_id">
                <option value="">Selecciona un equipo</option> {{-- Devuelve un error por 'director_id' => 'required' --}}

                @foreach ($teams as $team)
                    {{-- @if lo usamos para dejar seleccionado cocreatmente la opcion que coincida la old con al opcion --}}
                    <option value="{{ $team->id }}" @if (old('team_id') == $team->id) selected @endif>
                        {{ $team->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Estado del equipo</label>
            <select name="status">
                <option value="inscrito" @selected(old('status') == 'inscrito')>Inscrito</option>
                <option value="pendiente" @selected(old('status') == 'pendiente')>Pendiente</option>
                <option value="eliminado" @selected(old('status') == 'eliminado')>Eliminado</option>
                <option value="campeon" @selected(old('status') == 'campeon')>Campeón</option>
            </select>
            <br>
        </div>

        <div>
            <label for="position">Posición:</label>
            <input type="number" name="position" id="position" value="{{ old('position') }}" min="1">
        </div>

        <button type="submit">Guardar campeonato</button>
    </form>


@endsection