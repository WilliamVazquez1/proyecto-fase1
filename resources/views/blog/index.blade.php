@extends('layouts.app')

@section('content')
<style>
    .blog-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 15px;
    }

    .blog-title {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    /* Tarjetas principales */
    .blog-card {
        display: block;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 25px;
        box-shadow: 0px 3px 10px rgba(0,0,0,0.12);
        transition: transform .2s ease-in-out;
        text-decoration: none;
        color: inherit;
    }

    .blog-card:hover {
        transform: scale(1.02);
    }

    .blog-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .blog-card-content {
        padding: 15px;
    }

    .blog-category {
        font-size: 12px;
        font-weight: bold;
        color: #0a5c74;
        margin-bottom: 5px;
    }

    .blog-card-title {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .blog-meta {
        font-size: 12px;
        color: gray;
        margin-bottom: 10px;
    }

    .blog-description {
        font-size: 14px;
        color: #333;
    }

    /* Sidebar */
    .blog-sidebar-title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
        border-bottom: 2px solid #ddd;
        padding-bottom: 8px;
    }

    .sidebar-item {
        display: flex;
        gap: 10px;
        margin-bottom: 18px;
    }

    .sidebar-item img {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
    }

    .sidebar-item-title {
        font-size: 14px;
        font-weight: bold;
    }
</style>

<div class="blog-container">

    <h1 class="blog-title">Blog de Casa Vázquez</h1>

    <div class="blog-grid">

        <!-- 🟩 COLUMNA IZQUIERDA (ARTÍCULOS GRANDES) -->
        <div>

            <!-- ARTÍCULO 1 -->
            <a href="#" class="blog-card">
                <img src="{{ asset('images/blog.jpg') }}" alt="Articulo 1">
                <div class="blog-card-content">
                    <div class="blog-category">ARQUITECTURA</div>
                    <h2 class="blog-card-title">Diseño de interiores elegante y moderno</h2>
                    <div class="blog-meta">Por Casa Vázquez • 2025</div>
                    <p class="blog-description">
                        Descubre ideas de diseño moderno y minimalista para transformar tus espacios...
                    </p>
                </div>
            </a>

            <!-- ARTÍCULO 2 -->
            <a href="#" class="blog-card">
                <img src="{{ asset('images/sala_estar.jpg') }}" alt="Articulo 2">
                <div class="blog-card-content">
                    <div class="blog-category">DISEÑO</div>
                    <h2 class="blog-card-title">Tendencias para salas en 2025</h2>
                    <div class="blog-meta">Por Casa Vázquez • 2025</div>
                    <p class="blog-description">
                        Ideas, materiales y estilos modernos para renovar tu sala este año...
                    </p>
                </div>
            </a>

            <!-- ARTÍCULO 3 -->
            <a href="#" class="blog-card">
                <img src="{{ asset('images/proyectos.jpg') }}" alt="Articulo 3">
                <div class="blog-card-content">
                    <div class="blog-category">PROYECTOS</div>
                    <h2 class="blog-card-title">Cómo planear tu remodelación</h2>
                    <div class="blog-meta">Por Casa Vázquez • 2025</div>
                    <p class="blog-description">
                        Te explicamos los pasos, tips y tiempos ideales para remodelar tu casa sin estrés...
                    </p>
                </div>
            </a>

        </div>

        <!-- 🟦 COLUMNA DERECHA (SIDEBAR COMPLETO) -->
        <div>

            <h3 class="blog-sidebar-title">NO TE PIERDAS</h3>

            <div class="sidebar-item">
                <img src="{{ asset('images/galeria.jpg') }}" alt="">
                <div>
                    <div class="sidebar-item-title">Decoración de interiores 2025</div>
                    <small>Casa Vázquez</small>
                </div>
            </div>

            <div class="sidebar-item">
                <img src="{{ asset('images/blog.jpg') }}" alt="">
                <div>
                    <div class="sidebar-item-title">Guía rápida para elegir muebles</div>
                    <small>Casa Vázquez</small>
                </div>
            </div>

            <div class="sidebar-item">
                <img src="{{ asset('images/sala_estar.jpg') }}" alt="">
                <div>
                    <div class="sidebar-item-title">Cómo iluminar espacios pequeños</div>
                    <small>Casa Vázquez</small>
                </div>
            </div>

            <!-- NUEVA SECCIÓN: HABLA CON NOSOTROS -->
            <h3 class="blog-sidebar-title" style="margin-top: 30px;">HABLA CON NOSOTROS</h3>

            <div style="font-size: 14px; line-height: 1.6;">

                <p><strong>📞 Teléfono:</strong><br>
                <a href="tel:+527220000000">+52 722 000 0000</a></p>

                <p><strong>💬 WhatsApp:</strong><br>
                <a href="https://wa.me/527220000000" target="_blank">Enviar mensaje</a></p>

                <p><strong>📧 Correo:</strong><br>
                contacto@casavazquez.com</p>

                <p><strong>🕒 Horario:</strong><br>
                Lunes a Sábado<br>
                9:00 AM – 7:00 PM</p>

                <p><strong>📍 Ubicación:</strong><br>
                Toluca, Estado de México</p>

            </div>

        </div>

    </div>

</div>

@endsection
