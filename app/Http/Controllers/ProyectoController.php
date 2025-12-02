<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Usuario;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    // Mostrar todos los proyectos
    public function index()
    {
        $proyectos = Proyecto::with('usuario')->get();
        return view('proyectos.index', compact('proyectos'));
    }

    // Mostrar formulario para crear proyecto
    public function create()
    {
        $usuarios = Usuario::all();
        return view('proyectos.create', compact('usuarios'));
    }

    // Guardar proyecto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'id_usuario' => 'required|exists:users,id_usuario',
        ]);

        Proyecto::create($validated);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $usuarios = Usuario::all();
        return view('proyectos.edit', compact('proyecto', 'usuarios'));
    }

    // Actualizar proyecto
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'id_usuario' => 'required|exists:users,id_usuario',
        ]);

        $proyecto = Proyecto::findOrFail($id);
        $proyecto->update($validated);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado correctamente.');
    }

    // Eliminar proyecto
    public function destroy($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->delete();

        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado correctamente.');
    }
    // Página pública con todos los proyectos
public function public()
{
    $proyectos = Proyecto::all();
    return view('proyectos.public', compact('proyectos'));
}

// Página pública de detalles
public function publicShow($id)
{
    $proyecto = Proyecto::findOrFail($id);
    return view('proyectos.public_show', compact('proyecto'));
}

}
