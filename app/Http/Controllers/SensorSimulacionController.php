<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorSimulacionController extends Controller
{
    // Generar datos simulados
    public function index()
    {
        $sensores = [];

        // Simular 20 registros de sensores
        for ($i = 1; $i <= 20; $i++) {
            $sensores[] = [
                'id' => $i,
                'temperatura' => rand(180, 300) / 10, // 18.0 - 30.0 °C
                'humedad'     => rand(40, 80),       // 40 - 80 %
                'luz'         => rand(200, 900),     // Lumens
                'hora'        => now()->subMinutes(20 - $i)->format('H:i:s'),
            ];
        }

        return view('simulacion', compact('sensores'));
    }
}
