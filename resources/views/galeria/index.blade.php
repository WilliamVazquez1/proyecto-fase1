@extends('layouts.app')

@section('content')
<style>
    .galeria-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
        margin-top: 30px;
    }

    .galeria-item {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        cursor: pointer;
        height: 220px;
    }

    .galeria-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .3s ease-in-out;
    }

    .galeria-item:hover img {
        transform: scale(1.08);
    }

    .galeria-item h3 {
        position: absolute;
        top: 10px;
        left: 10px;
        color: white;
        font-size: 22px;
        font-weight: 900;
        text-shadow: 2px 2px 6px rgba(0,0,0,0.8);
        margin: 0;
    }
</style>

<h1 class="text-center mt-4">Galería</h1>

<div class="galeria-grid">

    <!-- EJEMPLO DE CATEGORÍAS -->
    <div class="galeria-item">
        <img src="{{ asset('images/sala_estar.jpg') }}" alt="Salas">
        <h3>SALAS</h3>
    </div>

    <div class="galeria-item">
        <img src="{{ asset('images/blog.jpg') }}" alt="Habitaciones">
        <h3>HABITACIONES</h3>
    </div>

    <div class="galeria-item">
        <img src="{{ asset('images/galeria.jpg') }}" alt="Comedores">
        <h3>COMEDORES</h3>
    </div>

    <div class="galeria-item">
        <img src="{{ asset('images/proyectos.jpg') }}" alt="Cocinas">
        <h3>COCINAS</h3>
    </div>

    <div class="galeria-item">
        <img src="{{ asset('images/banos.jpg') }}" alt="Baños">
        <h3>BAÑOS</h3>
    </div>

    <div class="galeria-item">
        <img src="{{ asset('images/terraza.jpg') }}" alt="Terrazas">
        <h3>TERRAZAS</h3>
    </div>

    <div class="galeria-item">
        <img src="{{ asset('images/sala2.jpg') }}" alt="Familias">
        <h3>FAMILIAS</h3>
    </div>

     <div class="galeria-item">
        <img src="{{ asset('images/sala3.jpg') }}" alt="Sala de estar">
        <h3>SALA DE ESTAR</h3>
    </div>

</div>
@endsection
