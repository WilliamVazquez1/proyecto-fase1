@extends('layouts.app')

@section('content')

<div class="container py-5">
    <h1 class="text-center mb-5">Nuestros Proyectos</h1>

    <div class="row g-4">
        @foreach ($proyectos as $proyecto)
            @php
                // Asignar imagen según el ID del proyecto
                $imagenes = [
                    5 => 'sala_estar.jpg',
                    6 => 'galeria.jpg',
                    7 => 'blog.jpg',
                ];
                $imagenProyecto = $imagenes[$proyecto->id_proyectos] ?? 'default.jpg';
            @endphp

            <div class="col-md-4">
                <div class="card shadow-sm h-100">

                    {{-- Imagen del proyecto --}}
                    <img src="{{ asset('images/' . $imagenProyecto) }}" class="card-img-top" alt="{{ $proyecto->nombre }}">

                    <div class="card-body">
                        <h4 class="card-title">{{ $proyecto->nombre }}</h4>
                        <p class="card-text">{{ Str::limit($proyecto->descripcion, 120) }}</p>

                        <a href="{{ route('proyectos.public.show', $proyecto->id_proyectos) }}"
                           class="btn btn-dark w-100">
                            Ver Detalles
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

@endsection
