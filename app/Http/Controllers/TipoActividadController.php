<?php

namespace App\Http\Controllers;

use App\Models\TipoActividad;
use Illuminate\Http\Request;

class TipoActividadController extends Controller
{
    /** Mostrar listado de tipos de actividad */
    public function index()
    {
        $tipos = TipoActividad::all();
        return view('tipo_actividades.index', compact('tipos'));
    }

    /** Formulario para crear un nuevo tipo de actividad */
    public function create()
    {
        return view('tipo_actividades.create');
    }

    /** Guardar un tipo de actividad */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        TipoActividad::create($request->only('nombre'));

        return redirect()->route('tipos-actividad.index')
                        ->with('success', 'Tipo de actividad registrado correctamente');
    }

    /** Mostrar formulario de edición */
    public function edit($id)
    {
        $tipo = TipoActividad::findOrFail($id);
        return view('tipo_actividades.edit', compact('tipo'));
    }

    /** Actualizar tipo de actividad */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $tipo = TipoActividad::findOrFail($id);
        $tipo->update($request->only('nombre'));

        return redirect()->route('tipos-actividad.index')
                        ->with('success', 'Tipo de actividad actualizado correctamente');
    }

    /** Eliminar tipo de actividad */
    public function destroy($id)
    {
        $tipo = TipoActividad::findOrFail($id);
        $tipo->delete();

        return redirect()->route('tipos-actividad.index')
                        ->with('success', 'Tipo de actividad eliminado');
    }
}
