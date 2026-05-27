@extends('layouts.app')

@section('title', 'Crear equipo')

@section('content')
    <h1>Crear equipo</h1>

    <x-errors title="Errores al crear equipo" />

    <form action="{{ url('/teams') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
        </div>

        <div>
            <label for="city">Ciudad:</label>
            <input type="text" name="city" id="city" value="{{ old('city') }}">
        </div>

        <div>
            <label for="coach">Entrenador/a:</label>
            <input type="text" name="coach" id="coach" value="{{ old('coach') }}">
        </div>

        <div>{{--  Importante:  enctype="multipart/form-data" --}}           
            <label for="logo">Logo:</label>
            <input type="file" name="logo" id="logo">
        </div>

        <button type="submit">Guardar equipo</button>
    </form>

    <br>

    <a href="{{ url('/teams') }}">Volver al listado</a>
@endsection