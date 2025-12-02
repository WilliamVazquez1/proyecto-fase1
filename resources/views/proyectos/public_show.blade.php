@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h1>{{ $proyecto->nombre }}</h1>

    <p class="text-muted">{{ $proyecto->created_at->format('d/m/Y') }}</p>

    <img src="{{ asset('images/proyecto_default.jpg') }}" class="img-fluid mb-4">

    <p class="fs-5">{{ $proyecto->descripcion }}</p>

</div>

@endsection
