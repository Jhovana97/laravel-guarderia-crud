<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Nino;
use App\Models\TipoActividad;
use Illuminate\Http\Request;

class ActividadController extends Controller
{
    /** Mostrar listado de actividades */
    public function index()
    {
        $actividades = Actividad::with(['nino', 'tipoActividad'])->get();
        return view('actividades.index', compact('actividades'));
    }

    /** Formulario para crear actividad */
    public function create()
    {
        $ninos = Nino::all();
        $tipos = TipoActividad::all();
        return view('actividades.create', compact('ninos', 'tipos'));
    }

    /** Guardar actividad */
    public function store(Request $request)
    {
        $request->validate([
            'nino_id' => 'required|exists:ninos,id',
            'tipo_actividad_id' => 'required|exists:tipos_actividad,id', // corregido
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string'
        ]);

        Actividad::create($request->all());

        return redirect()->route('actividades.index')
                        ->with('success', 'Actividad registrada correctamente');
    }

    /** Mostrar actividad */
    public function show($id)
    {
        $actividad = Actividad::with(['nino', 'tipoActividad'])->findOrFail($id);
        return view('actividades.show', compact('actividad'));
    }

    /** Formulario para editar actividad */
    public function edit($id)
    {
        $actividad = Actividad::findOrFail($id);
        $ninos = Nino::all();
        $tipos = TipoActividad::all();
        return view('actividades.edit', compact('actividad', 'ninos', 'tipos'));
    }

    /** Actualizar actividad */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nino_id' => 'required|exists:ninos,id',
            'tipo_actividad_id' => 'required|exists:tipos_actividad,id', // corregido
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string'
        ]);

        $actividad = Actividad::findOrFail($id);
        $actividad->update($request->all());

        return redirect()->route('actividades.index')
                        ->with('success', 'Actividad actualizada correctamente');
    }

    /** Eliminar actividad */
    public function destroy($id)
    {
        $actividad = Actividad::findOrFail($id);
        $actividad->delete();

        return redirect()->route('actividades.index')
                        ->with('success', 'Actividad eliminada correctamente');
    }
}
