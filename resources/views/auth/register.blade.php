@extends('layouts.app')

@section('content')
<div class="col-md-6 offset-md-3">
    <h2>Registro de Usuario</h2>
    <form method="POST" action="{{ url('/register') }}">
        @csrf
        <div class="mb-3">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Contraseña:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirmar Contraseña:</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-success">Registrarse</button>
        <a href="{{ route('login') }}" class="btn btn-link">Ya tengo cuenta</a>
    </form>
</div>
@endsection
