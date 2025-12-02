<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class Proyecto3DController extends Controller
{
    public function show($id)
    {
        $proyecto = Proyecto::with('presupuestos')->findOrFail($id);

        // Sensores simulados para todos los presupuestos
        $sensores = [];
        foreach ($proyecto->presupuestos as $presupuesto) {
            $sensores[] = [
                'id' => $presupuesto->id_presupuestos,
                'nombre' => $presupuesto->concepto,
                'temperatura' => rand(18, 30),
                'humedad' => rand(40, 80),
                'luz' => rand(200, 900),
            ];
        }

        // Imagen específica del proyecto (modifica el nombre de la imagen para cada proyecto)
        // Imagen específica del proyecto
$imagen = match($proyecto->id_proyectos) {
    5 => asset('images/sala_estar.jpg'),   // Proyecto 5 -> sala
    6 => asset('images/galeria.jpg'),      // Proyecto 6 -> comedor
    7 => asset('images/blog.jpg'),  // Proyecto 7 -> domótica
    default => asset('images/default3d.jpg'),
};


        return view('proyecto-3d', compact('proyecto', 'sensores', 'imagen'));
    }
}
