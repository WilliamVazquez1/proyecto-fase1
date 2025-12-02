@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <h1 class="mb-3 mb-md-0">Listado de Proyectos</h1>
        <a href="{{ route('proyectos.create') }}" class="btn btn-primary">Crear Nuevo Proyecto</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre del Proyecto</th>
                    <th>Descripción</th>
                    <th>Cliente</th>
                    <th>Fecha de Creación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proyectos as $proyecto)
                    @php
                        // Asignar imagen según el ID del proyecto
                        $imagenes = [
                            5 => 'sala_estar.jpg',
                            6 => 'galeria.jpg',
                            7 => 'blog.jpg',
                        ];
                        $imagenProyecto = $imagenes[$proyecto->id_proyectos] ?? 'default.jpg';
                    @endphp

                    <tr>
                        <td>{{ $proyecto->id_proyectos }}</td>

                        <!-- Columna de imagen -->
                        <td>
                            <img src="{{ asset('images/' . $imagenProyecto) }}" 
                                 alt="{{ $proyecto->nombre }}" 
                                 style="width:100px; height:auto; border-radius:5px;">
                        </td>

                        <td>{{ $proyecto->nombre }}</td>
                        <td>{{ $proyecto->descripcion ?? '-' }}</td>
                        <td>{{ $proyecto->usuario->nombre ?? 'Sin usuario' }}</td>
                        <td>{{ $proyecto->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('proyectos.edit', $proyecto->id_proyectos) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('proyectos.destroy', $proyecto->id_proyectos) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este proyecto?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
