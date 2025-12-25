<?php

namespace App\Http\Controllers;

// Importamos los modelos necesarios
use App\Models\Nino;
use App\Models\Tutor;
use Illuminate\Http\Request;

class NinoController extends Controller
{
    /**Mostrar listado de niños
     * Obtiene todos los niños con su tutor asociado
     * y los envía a la vista 'ninos/index'
     */
    public function index()
    {
        $ninos = Nino::with('tutor')->get(); // Consulta + relación
        return view('ninos.index', compact('ninos'));
    }

    /**CREATE → Formulario para registrar un niño nuevo
     * Aquí obtenemos los tutores para mostrarlos en un <select>
     */
    public function create()
    {
        $tutores = Tutor::all(); // Necesario para seleccionar tutor asignado
        return view('ninos.create', compact('tutores'));
    }

    /**
     *Guarda un niño en la base de datos
     * Valida los datos recibidos del formulario y crea el registro
     */
    public function store(Request $request)
    {
        // Validación antes de guardar
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'tutor_id' => 'required|exists:tutores,id' // Debe existir en tutores
        ]);

        // Guardar registro en la BD
        Nino::create($request->all());

        // Redirecciona con mensaje flash
        return redirect()->route('ninos.index')->with('success','Niño registrado correctamente');
    }

    /**
     *Muestra los datos detallados de un niño
     * Incluye su tutor y sus actividades registradas
     */
    public function show($id)
    {
        $nino = Nino::with('tutor','actividades')->findOrFail($id); // with = trae relaciones
        return view('ninos.show', compact('nino'));
    }

    /**
     * 🟢 EDIT → Formulario para editar un registro existente
     * También cargamos los tutores para cambiar asignación
     */
    public function edit($id)
    {
        $nino = Nino::findOrFail($id); // Busca o muestra error si no existe
        $tutores = Tutor::all(); // Necesario para el select de tutores
        return view('ninos.edit', compact('nino','tutores'));
    }

    /**
     * 🟢 UPDATE → Procesa el formulario de edición y actualiza el niño
     */
    public function update(Request $request, $id)
    {
        // Validación igual que en STORE
        $request->validate([
            'nombre' => 'required|max:255',
            'fecha_nacimiento' => 'required|date',
            'tutor_id' => 'required|exists:tutores,id'
        ]);

        // Buscar niño y actualizar con datos recibidos
        $nino = Nino::findOrFail($id);
        $nino->update($request->all());

        return redirect()->route('ninos.index')->with('success', 'Niño actualizado correctamente');
    }

    /**
     *Elimina un registro de niño
     * Si tiene actividades asociadas, depende de la regla cascade en la BD
     */
    public function destroy($id)
    {
        $nino = Nino::findOrFail($id); // Verifica que exista
        $nino->delete(); // Elimina

        return redirect()->route('ninos.index')->with('success', 'Niño eliminado');
    }
}
