@extends('layouts.app')
@section('title', 'Inicio')
@section('content')
<p>Bienvenido/a a TxurdiSports</p>
<p>Sistema de gestión de campeonatos deportivos</p>

<p>Total de campeonatos: {{ $totalChampionships }}</p>
<p>Total de equipos: {{ $totalTeams }}</p>
<p>Último campeonato creado: {{ $lastChampionship->name }}</p>
<p>Campeonato con más equipos inscritos: {{ $biggestChampionship->name }}</p>
@endsection