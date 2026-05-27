<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    /**
     * Listado de equipos.
     */
    public function index()
    {
        // Cargamos también los campeonatos para poder contar en cuántos participa cada equipo
        $teams = Team::with('championships')->simplePaginate(5);

        return view('teams.index', compact('teams'));
    }

    /**
     * Formulario para crear un equipo.
     */
    public function create()
    {
        return view('teams.create');
    }

    /**
     * Guardar un nuevo equipo.
     */
    public function store(Request $request)
    {
        // Validamos los datos del formulario
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'coach' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Por defecto, la ruta del logo será null
        $rutaLogo = null;

        // Si el usuario sube un logo, lo guardamos en storage/app/public/teams
        if ($request->hasFile('logo')) {
            $rutaLogo = $request->file('logo')->store('teams', 'public');
        }

        // Creamos el equipo
        Team::create([
            'name' => $request->input('name'),
            'city' => $request->input('city'),
            'coach' => $request->input('coach'),
            'logo' => $rutaLogo,
        ]);

        return redirect('/teams')->with('success', 'Equipo creado correctamente.');
    }

    /**
     * Mostrar detalle de un equipo.
     */
    public function show($id)
    {
        // Cargamos los campeonatos relacionados con este equipo
        $team = Team::with('championships')->find($id);

        if (!$team) {
            return redirect('/teams')->with('error', 'Equipo no encontrado.');
        }

        return view('teams.show', compact('team'));
    }

    /**
     * Formulario para editar un equipo.
     */
    public function edit($id)
    {
        $team = Team::find($id);

        if (!$team) {
            return redirect('/teams')->with('error', 'Equipo no encontrado.');
        }

        return view('teams.edit', compact('team'));
    }

    /**
     * Actualizar un equipo.
     */
    public function update(Request $request, $id)
    {
        $team = Team::find($id);

        if (!$team) {
            return redirect('/teams')->with('error', 'Equipo no encontrado.');
        }

        // Validamos los datos
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'coach' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Mantenemos el logo actual por defecto
        $rutaLogo = $team->logo;

        // Si se sube una nueva imagen, borramos la anterior y guardamos la nueva
        if ($request->hasFile('logo')) {

            // Si tenía logo anterior, lo borramos de storage
            if ($team->logo) {
                Storage::disk('public')->delete($team->logo);
            }

            // Guardamos el nuevo logo
            $rutaLogo = $request->file('logo')->store('teams', 'public');
        }

        // Actualizamos el equipo
        $team->update([
            'name' => $request->input('name'),
            'city' => $request->input('city'),
            'coach' => $request->input('coach'),
            'logo' => $rutaLogo,
        ]);

        return redirect('/teams')->with('success', 'Equipo actualizado correctamente.');
    }

    /**
     * Eliminar un equipo.
     */
    public function delete($id)
    {
        $team = Team::with('championships')->find($id);

        if (!$team) {
            return redirect('/teams')->with('error', 'Equipo no encontrado.');
        }

        /*
            Restricción opcional:
            Si el equipo participa en campeonatos, no dejamos borrarlo.
        */
        if ($team->championships->count() > 0) {
            return redirect('/teams')->with('error', 'No se puede borrar el equipo porque participa en algún campeonato.');
        }

        // Borramos el logo si existe
        if ($team->logo) {
            Storage::disk('public')->delete($team->logo);
        }

        $team->delete();

        return redirect('/teams')->with('success', '"' . $team->name . '" ha sido borrado correctamente.');
    }
}
