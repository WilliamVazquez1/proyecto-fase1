@extends('layouts.app')

@section('content')

<!-- SECCIÓN PRINCIPAL -->
<div class="section-grid">
    <div class="container-fluid">
        <div class="row g-3">
            <!-- COLUMNA IZQUIERDA: Proyectos -->
            <div class="col-lg-8 col-md-12">
                <a href="{{ route('proyectos.public') }}" class="text-decoration-none">
                    <div class="grid-left position-relative hover-effect">
                        <img src="{{ asset('images/proyectos.jpg') }}" alt="Proyectos">
                        <div class="label-overlay">PROYECTOS</div>
                    </div>
                </a>
            </div>

            <!-- COLUMNA DERECHA -->
            <div class="col-lg-4 col-md-12 grid-right d-flex flex-column">
                <!-- Blog -->
                <a href="{{ route('blog.public') }}" class="text-decoration-none">
                    <div class="top position-relative hover-effect">
                        <img src="{{ asset('images/blog.jpg') }}" alt="Blog">
                        <div class="label-overlay">BLOG</div>
                    </div>
                </a>

                <!-- Galería -->
                <a href="{{ route('galeria.public') }}" class="text-decoration-none">
                    <div class="bottom position-relative hover-effect">
                        <img src="{{ asset('images/galeria.jpg') }}" alt="Galería">
                        <div class="label-overlay label-galeria">GALERÍA</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ESTILOS -->
<style>
/* --- GRID PRINCIPAL --- */
.section-grid {
    max-width: 1100px;
    margin: 60px auto;
    padding: 0 15px;
}

.grid-left img,
.grid-right img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 12px;
    transition: transform 0.6s ease, filter 0.6s ease;
}

/* Altura fija para mantener alineación perfecta */
.grid-left {
    height: 520px;
    border-radius: 12px;
    overflow: hidden;
}

/* Columna derecha: dos bloques iguales */
.grid-right .top,
.grid-right .bottom {
    height: 250px; /* 🔥 AJUSTADO PARA ALINEARSE AL TOTAL DE 520px */
    overflow: hidden;
    border-radius: 12px;
    margin-bottom: 20px;
}

/* quitamos el margen del último */
.grid-right .bottom {
    margin-bottom: 0;
}

/* Overlay del texto */
.label-overlay {
    position: absolute;
    top: 25px;
    left: 28px;
    z-index: 2;
    color: rgba(255,255,255,0.95);
    font-size: 2.2rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.5);
    transition: all 0.4s ease;
}

/* Hover */
.hover-effect:hover img {
    transform: scale(1.05);
    filter: brightness(0.9);
}

.hover-effect:hover .label-overlay {
    transform: translateY(-5px);
    color: #fff;
}

/* Responsividad */
@media (max-width: 992px) {
    .grid-left { height: 400px; }
    .grid-right .top, .grid-right .bottom { height: 200px; }
}
</style>

@endsection
