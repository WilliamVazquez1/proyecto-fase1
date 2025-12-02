<?php

namespace App\Http\Controllers;

use App\Models\Presupuesto;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class PresupuestoController extends Controller
{
    // Mostrar todos los presupuestos
 public function index()
{
    $presupuestos = Presupuesto::with('proyecto')->get();

    // Generar sensores simulados para cada presupuesto
    foreach ($presupuestos as $presupuesto) {
        $sensoresSimulados = [];
        $numSensores = rand(3, 5); // 3-5 sensores por presupuesto

        for ($i = 1; $i <= $numSensores; $i++) {
            // Personalizar temperatura según el concepto
            $baseTemp = 20;
            if (str_contains(strtolower($presupuesto->concepto), 'frio')) {
                $baseTemp = 15;
            } elseif (str_contains(strtolower($presupuesto->concepto), 'calor')) {
                $baseTemp = 25;
            }

            $sensoresSimulados[] = [
                'id' => $i,
                'temperatura' => round($baseTemp + rand(-3, 3) + rand(0,9)/10, 1),
                'humedad' => rand(40, 80),
                'luz' => rand(200, 900),
                'hora' => now()->subMinutes($i)->format('H:i:s'),
            ];
        }

        $presupuesto->sensores = $sensoresSimulados;
    }

    return view('presupuestos.index', compact('presupuestos'));
}


    // Mostrar formulario para crear uno nuevo
    public function create()
    {
        $proyectos = Proyecto::all();
        return view('presupuestos.create', compact('proyectos'));
    }

    // Guardar un nuevo presupuesto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'proyecto_id' => 'required|exists:proyectos,id_proyectos',
            'concepto' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $validated['total'] = $validated['cantidad'] * $validated['precio_unitario'];

        Presupuesto::create($validated);

        return redirect()->route('presupuestos.index')->with('success', 'Presupuesto creado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $proyectos = Proyecto::all();
        return view('presupuestos.edit', compact('presupuesto', 'proyectos'));
    }

    // Actualizar un presupuesto existente
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'proyecto_id' => 'required|exists:proyectos,id_proyectos',
            'concepto' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $validated['total'] = $validated['cantidad'] * $validated['precio_unitario'];

        $presupuesto = Presupuesto::findOrFail($id);
        $presupuesto->update($validated);

        return redirect()->route('presupuestos.index')->with('success', 'Presupuesto actualizado correctamente.');
    }

    // Eliminar presupuesto
    public function destroy($id)
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $presupuesto->delete();

        return redirect()->route('presupuestos.index')->with('success', 'Presupuesto eliminado correctamente.');
    }
}
