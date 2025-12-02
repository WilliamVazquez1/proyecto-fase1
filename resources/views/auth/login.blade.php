@extends('layouts.app')

@section('content')
<div class="col-md-6 offset-md-3">
    <h2>Iniciar Sesión</h2>
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Contraseña:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary">Entrar</button>
        <a href="{{ route('register') }}" class="btn btn-link">Crear cuenta</a>
    </form>
</div>
@endsection
