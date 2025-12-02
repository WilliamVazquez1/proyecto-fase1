<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Mostrar la página principal del blog
     */
    public function public()
    {
        // Si más adelante quieres enviar datos, puedes pasarlos aquí
        // Ejemplo: $posts = Post::all();

        return view('blog.index'); // resources/views/blog/index.blade.php
    }
}
