@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <!-- Cabecera y botón de crear -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <h1 class="mb-3 mb-md-0">Listado de Presupuestos</h1>
        <a href="{{ route('presupuestos.create') }}" class="btn btn-primary shadow-sm">Crear Nuevo Presupuesto</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive mb-4">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Proyecto</th>
                    <th>Concepto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presupuestos as $presupuesto)
                    <tr>
                        <td>{{ $presupuesto->id_presupuestos }}</td>
                        <td>{{ $presupuesto->proyecto->nombre ?? 'Sin proyecto' }}</td>
                        <td>
                            {{ $presupuesto->concepto }}

                            <!-- Imagen del proyecto -->
                            @if($presupuesto->proyecto && isset($presupuesto->proyecto->imagen))
                                <div class="mt-2">
                                    <img src="{{ asset($presupuesto->proyecto->imagen) }}" 
                                         alt="{{ $presupuesto->concepto }}" 
                                         style="width:100px; height:auto; border-radius:5px;">
                                </div>
                            @endif
                        </td>
                        <td>{{ $presupuesto->cantidad }}</td>
                        <td>${{ number_format($presupuesto->precio_unitario, 2) }}</td>
                        <td>${{ number_format($presupuesto->total, 2) }}</td>
                        <td class="d-flex gap-1">
                            <!-- Botones -->
                            <a href="{{ route('presupuesto.3d', $presupuesto->proyecto->id_proyectos) }}" class="btn btn-sm btn-outline-success">
                                Ver 3D
                            </a>
                            <a href="{{ route('presupuestos.edit', $presupuesto->id_presupuestos) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('presupuestos.destroy', $presupuesto->id_presupuestos) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este presupuesto?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Acordeón de sensores -->
                    <tr>
                        <td colspan="7">
                            <div class="accordion" id="accordionSensor{{ $presupuesto->id_presupuestos }}">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $presupuesto->id_presupuestos }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $presupuesto->id_presupuestos }}" aria-expanded="false" aria-controls="collapse{{ $presupuesto->id_presupuestos }}">
                                            Sensores Simulados para {{ $presupuesto->concepto }}
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $presupuesto->id_presupuestos }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $presupuesto->id_presupuestos }}" data-bs-parent="#accordionSensor{{ $presupuesto->id_presupuestos }}">
                                        <div class="accordion-body p-0">
                                            <table class="table table-bordered mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>ID Sensor</th>
                                                        <th>Temperatura (°C)</th>
                                                        <th>Humedad (%)</th>
                                                        <th>Luz (Lumens)</th>
                                                        <th>Hora</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($presupuesto->sensores as $sensor)
                                                        <tr>
                                                            <td>{{ $sensor['id'] }}</td>
                                                            <td>{{ $sensor['temperatura'] }}</td>
                                                            <td>{{ $sensor['humedad'] }}</td>
                                                            <td>{{ $sensor['luz'] }}</td>
                                                            <td>{{ $sensor['hora'] }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay presupuestos registrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
