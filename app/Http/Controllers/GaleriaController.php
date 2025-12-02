<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaleriaController extends Controller
{
    /**
     * Mostrar la página principal de la galería
     */
    public function public()
    {
        // Si quieres enviar imágenes o datos dinámicos, puedes pasarlos aquí
        // Ejemplo: $imagenes = Imagen::all();

        return view('galeria.index'); // resources/views/galeria/index.blade.php
    }
}
