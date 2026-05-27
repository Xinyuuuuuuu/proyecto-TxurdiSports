<?php

namespace App\Http\Controllers;

use App\Models\Championship;
use App\Models\Team;
use Illuminate\Http\Request;

class ChampionshipController extends Controller
{
    //
    public function home()
    {
        $championships = Championship::with('teams')->get();

        // Totales
        $totalChampionships = Championship::count();
        $totalTeams = Team::count();

        // Último campeonato creado
        $lastChampionship = Championship::orderBy('created_at', 'desc')->first();

        // Campeonato con más equipos inscritos
        $biggestChampionship = Championship::withCount('teams')->orderBy('teams_count', 'desc')->first();

        return view('home', compact('championships', 'lastChampionship', 'totalChampionships', 'totalTeams', 'biggestChampionship'));
    }

    public function index()
    {
        $championships = Championship::with('teams')->simplePaginate(2);

        return view('championships.index', compact('championships'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('championships.create', compact('teams'));
    }

    //store con PIVOT NO ARRAY
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sport' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',

            // Datos para la relación pivot
            'team_id' => 'required|exists:teams,id',
            'status' => 'required|string|in:inscrito,pendiente,eliminado,campeon',

            'position' => 'nullable|integer'
        ]);

        $championship = Championship::create([
            'name' => $request->input('name'),
            'sport' => $request->input('sport'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'location' => $request->input('location'),
        ]);

        $teamId = $request->input('team_id');
        $status = $request->input('status');

        $championship->teams()->attach($teamId, [
            'status' => $status, 
            'position' => $request->input('position'),
        ]);

        return redirect('/championships')->with('success', 'Campeonato creado correctamente.');
    }

    public function edit($id)
    {
        $championship = Championship::with(['teams'])->find($id);

        if (!$championship) {
            return redirect('/championships')->with('error', 'Campeonato no encontrada.');
        }

        $teams = Team::all(); //checkbox

        return view('championships.edit', compact('championship', 'teams',));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sport' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',

            // Validación de arrays
            'teams' => 'required|array|min:1',
            'teams.*' => 'exists:teams,id',

            'statuses' => 'required|array',
            'statuses.*' => 'required|string|in:inscrito,pendiente,eliminado,campeon',

            'positions' => 'nullable|array',
            'positions.*' => 'nullable|integer|min:1',
        ]);

        //-------Actualizar datos normales del campeonato------//
        $championship = Championship::find($id);

        if (!$championship) {
            return redirect('/championships')->with('error', 'Campeonato no encontrada');
        }

        $championship->update([
            'name' => $request->input('name'),
            'sport' => $request->input('sport'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'location' => $request->input('location'),
        ]);

        //-----------Construir array para la tabla pivot-----//
          // Construir array para la tabla pivot
    $datosPivot = [];

    foreach ($request->input('teams') as $teamId) { //not nullable pivot attribute
        $datosPivot[$teamId] = [
            'status' => $request->input('statuses')[$teamId],
            'position' => $request->input('positions')[$teamId] ?? null, //nullable
        ];
    }

    // Actualizar relación N:M
    $championship->teams()->sync($datosPivot);

    return redirect('/championships')->with('success', 'Campeonato actualizado correctamente');
    }

    public function delete ($id){
        $championship=Championship::find($id);

        if (!$championship) {
            return redirect('/championships')->with('error', 'No existe este cameonato');;
        }
        
        $championship->delete();

        return redirect ('/championships')->with('success','"'.$championship->name. '" ha sido borrado correctamente');
    }

    public function show($id)
    {
        $championship = Championship::with('teams')->find($id);

        if (!$championship) {
            return redirect('/championships')->with('error', 'Campeonato no encontrado.');
        }

        $totalTeams = $championship->teams->count();
        return view('championships.show', compact('championship', 'totalTeams'));
    }
}
