@extends('layouts.app')

@section('content')
<div style="position: relative; width: 100%; height: 100vh; overflow: hidden;">
    <!-- Imagen de fondo -->
    <img src="{{ $imagen }}" alt="Proyecto 3D" style="width:100%; height:100%; object-fit: cover;">

    <!-- Datos de sensores flotando -->
    <div style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.8); padding: 15px; border-radius: 10px; max-width: 300px;">
        <h4>Sensores</h4>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Temp (°C)</th>
                    <th>Humedad (%)</th>
                    <th>Luz</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sensores as $sensor)
                <tr>
                    <td>{{ $sensor['id'] }}</td>
                    <td>{{ $sensor['temperatura'] }}</td>
                    <td>{{ $sensor['humedad'] }}</td>
                    <td>{{ $sensor['luz'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
