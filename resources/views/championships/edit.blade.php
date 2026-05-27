@extends('layouts.app')
@section('title', 'Editar película')
@section('content')
    <h1>Editar {{ $championship->name }}</h1>

    <x-errors />

    <form action="{{ url('/championships/' . $championship->id . '/update') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nombre: </label>
            <input type="text" name="name" id="name" value="{{ old('name', $championship->name) }}">
        </div>

        <div>
            <label for="sport">Deporte:</label>
            <input type="text" name="sport" id="sport" value="{{ old('sport', $championship->sport) }}">
        </div>
        <div>
            <label for="start_date">Fecha inicio:</label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $championship->start_date) }}">
        </div>
        <div>
            <label for="end_date">Fecha fin:</label>
            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $championship->end_date) }}">
        </div>
        <div>
            <label for="location">Lugar:</label>
            <input type="text" name="location" id="location" value="{{ old('location', $championship->location) }}">
        </div>

        <hr>

        @if ($teams->isEmpty())
            <p>No hay equipos disponibles</p>
        @else
            @foreach ($teams as $team)

                {{-- Busca si el actor del bucle actual ya está asociado a la película --}}
                @php  
                    $teamActual = $championship->teams->firstWhere('id',$team->id);  

                     // Valores actuales de la pivot si el equipo ya está inscrito
                    $statusActual = $teamActual ? $teamActual->pivot->status : 'inscrito';
                    $positionActual = $teamActual ? $teamActual->pivot->position : null;
                @endphp

                <div>
                    <label>
                        <input type="checkbox"
                            name="teams[]" {{-- Envia un array de actores  --}}
                            value="{{ $team->id }}"{{-- Enviale el id al array --}}
                            {{-- Comprueba si 'actors' es array y si el id del actor actual está dentro de los actores seleccionados antes  --}}
                            @if ((is_array(old('teams')) && in_array($team->id, old('teams'))) || (!old('teams')&& $teamActual)) checked @endif>
                            {{-- @if($movie->actors->contains($actor->id)) checked @endif> --}}

                        {{ $team->name }}
                    </label>

                    <div>
                        <label>Estado del equipo</label>
                        <select name="statuses[{{ $team->id }}]">
                            <option value="inscrito"
                                @selected(old('statuses.' . $team->id, $statusActual) == 'inscrito')>
                                Inscrito
                            </option>
        
                            <option value="pendiente"
                                @selected(old('statuses.' . $team->id, $statusActual) == 'pendiente')>
                                Pendiente
                            </option>
        
                            <option value="eliminado"
                                @selected(old('statuses.' . $team->id, $statusActual) == 'eliminado')>
                                Eliminado
                            </option>
        
                            <option value="campeon"
                                @selected(old('statuses.' . $team->id, $statusActual) == 'campeon')>
                                Campeón
                            </option>
                        </select>
                        <br>
                    </div>

                    <div>
                        <label>Posición</label>
        
                        <input type="number"
                            name="positions[{{ $team->id }}]"
                            value="{{ old('positions.' . $team->id, $positionActual) }}"
                            min="1">
                    </div>
                </div>        
            @endforeach
        @endif

        

        <button type="submit">Actualizar</button>
    </form>
    <br>

    <a href="{{ url('/championships') }}">Volver al listado</a>
@endsection