<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    /** 
     * Mostrar listado de tutores
     */
    public function index()
    {
        $tutores = Tutor::all();
        return view('tutores.index', compact('tutores'));
    }

    /**
     * Formulario para registrar un tutor
     */
    public function create()
    {
        return view('tutores.create');
    }

    /**
     * Guardar tutor en la base de datos
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'correo_electronico' => 'nullable|email|max:255'
        ]);

        Tutor::create($request->all());

        return redirect()->route('tutores.index')->with('success', 'Tutor registrado correctamente');
    }

    /**
     * Mostrar un tutor específico
     */
    public function show($id)
    {
        $tutor = Tutor::findOrFail($id);
        return view('tutores.show', compact('tutor'));
    }

    /**
     * Formulario para editar tutor
     */
    public function edit($id)
    {
        $tutor = Tutor::findOrFail($id);
        return view('tutores.edit', compact('tutor'));
    }

    /**
     * Actualizar tutor
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'correo_electronico' => 'nullable|email|max:255'
        ]);

        $tutor = Tutor::findOrFail($id);
        $tutor->update($request->all());

        return redirect()->route('tutores.index')->with('success', 'Tutor actualizado correctamente');
    }

    /**
     * Eliminar tutor
     */
    public function destroy($id)
    {
        $tutor = Tutor::findOrFail($id);
        $tutor->delete();

        return redirect()->route('tutores.index')->with('success', 'Tutor eliminado correctamente');
    }
}
