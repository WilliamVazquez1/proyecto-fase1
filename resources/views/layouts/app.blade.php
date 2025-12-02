<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASA VAZQUEZ</title>

    <!-- Bootstrap y Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            padding-top: 80px; /* espacio para navbar fija */
            background-color: #f4f5f7; /* gris claro de fondo */
            font-family: 'Segoe UI', sans-serif;
            color: #212529;
        }

        /* --- NAVBAR --- */
        .navbar {
            background-color: #343a40 !important; /* gris oscuro */
            transition: background 0.3s ease;
        }
        .navbar.scrolled {
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        /* Marca CASA VAZQUEZ */
        .navbar-brand {
            font-family: 'Georgia', serif;
            font-style: italic;
            font-weight: 700;
            font-size: 1.8rem;
            color: #ffffff !important;
            letter-spacing: 1px;
        }

        /* Enlaces del menú */
        .navbar-nav .nav-link {
            font-weight: 500;
            font-size: 1rem;
            color: #f8f9fa !important;
            margin-right: 10px;
            transition: color 0.3s ease, transform 0.2s;
        }
        .navbar-nav .nav-link:hover {
            color: #d63447 !important;
            transform: scale(1.05);
        }

        /* Botón cerrar sesión */
        .btn-logout {
            background-color: #d63447;
            color: #fff !important;
            font-weight: 500;
            border: none;
            border-radius: 6px;
            padding: 6px 14px;
            transition: background 0.3s ease;
        }
        .btn-logout:hover {
            background-color: #b12a3a;
            color: #fff !important;
        }

        /* Contenedor principal */
        .container {
            max-width: 1200px;
        }

        /* Estilo minimalista general */
        h1, h2, h3, h4 {
            color: #2c2c2c;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            transition: background 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        /* Ajuste responsive */
        @media (max-width: 991px) {
            .navbar-nav { text-align: center; }
            .btn-logout { margin-top: 10px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">CASA VAZQUEZ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="#nosotros">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('proyectos.index') }}">Proyectos</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeria">Galería</a></li>
                <li class="nav-item"><a class="nav-link" href="#inspiracion">Inspiración</a></li>
                <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('presupuestos.index') }}">Presupuestos</a></li>
                <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link btn btn-logout ms-2" href="{{ route('logout') }}"
                       onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
</script>
</body>
</html>
