@extends('layouts.app')

@section('title', 'Editar equipo')

@section('content')
    <h1>Editar {{ $team->name }}</h1>

    <x-errors />

    <form action="{{ url('/teams/' . $team->id . '/update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ old('name', $team->name) }}">
        </div>

        <div>
            <label for="city">Ciudad:</label>
            <input type="text" name="city" id="city" value="{{ old('city', $team->city) }}">
        </div>

        <div>
            <label for="coach">Entrenador/a:</label>
            <input type="text" name="coach" id="coach" value="{{ old('coach', $team->coach) }}">
        </div>

        <div>
            <p>Logo actual:</p>

            @if ($team->logo)
                <img src="{{ asset('storage/' . $team->logo) }}" alt="Logo de {{ $team->name }}" width="150">
            @else
                <p>Este equipo no tiene logo.</p>
            @endif
        </div>

        <div>
            <label for="logo">Nuevo logo:</label>
            <input type="file" name="logo" id="logo">
        </div>

        <button type="submit">Actualizar equipo</button>
    </form>

    <br>

    <a href="{{ url('/teams') }}">Volver al listado</a>
@endsection