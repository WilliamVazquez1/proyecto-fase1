@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Editar Presupuesto #{{ $presupuesto->id_presupuestos }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('presupuestos.update', $presupuesto->id_presupuestos) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="proyecto_id" class="form-label">Proyecto</label>
            <select name="proyecto_id" id="proyecto_id" class="form-select" required>
                @foreach($proyectos as $proyecto)
                    <option value="{{ $proyecto->id_proyectos }}" 
                        {{ $presupuesto->proyecto_id == $proyecto->id_proyectos ? 'selected' : '' }}>
                        {{ $proyecto->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="concepto" class="form-label">Concepto</label>
            <input type="text" name="concepto" id="concepto" class="form-control" value="{{ $presupuesto->concepto }}" required>
        </div>

        <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" name="cantidad" id="cantidad" class="form-control" value="{{ $presupuesto->cantidad }}" required>
        </div>

        <div class="mb-3">
            <label for="precio_unitario" class="form-label">Precio Unitario</label>
            <input type="number" step="0.01" name="precio_unitario" id="precio_unitario" class="form-control" value="{{ $presupuesto->precio_unitario }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Presupuesto</button>
        <a href="{{ route('presupuestos.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>
@endsection
