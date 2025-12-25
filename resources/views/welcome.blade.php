<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardería Sonrisas</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos personalizados */
        .hero {
            background: url('https://images.unsplash.com/photo-1598866531275-9f58d2d8e97a?auto=format&fit=crop&w=1350&q=80') no-repeat center center;
            background-size: cover;
            color: white;
            height: 70vh;
            display: flex;
            align-items: center;
        }
        .hero-overlay {
            background-color: rgba(0, 123, 255, 0.6);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>

<!-- Menú de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">Guardería Sonrisas</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('ninos.index') }}">Niños</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('tutores.index') }}">Tutores</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('actividades.index') }}">Actividades</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('tipos-actividad.index') }}">Tipos de Actividad</a></li>
        </ul>
        </div>
    </div>
</nav>

<!-- Sección Hero -->
<section class="hero">
    <div class="hero-overlay text-center w-100">
        <div class="container">
            <h1 class="display-4 fw-bold">Bienvenidos a Guardería Sonrisas</h1>
            <p class="lead">Donde cada niño aprende, juega y crece feliz.</p>
            <a href="#ninos" class="btn btn-light btn-lg mt-3">Ver Niños</a>
        </div>
    </div>
</section>

<!-- Sección de Niños -->
<section id="ninos" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Nuestros Niños</h2>
        <p class="text-center mb-5">Gestiona y conoce a cada uno de los niños que forman parte de nuestra guardería.</p>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Niños Felices</h5>
                        <p class="card-text">Seguimiento personalizado de cada niño, con actividades y tutor asignado.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Aprendizaje</h5>
                        <p class="card-text">Actividades educativas y divertidas adaptadas a cada edad.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Cuidado Seguro</h5>
                        <p class="card-text">Personal capacitado y atención constante para garantizar la seguridad.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección de Tutores -->
<section id="tutores" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Tutores</h2>
        <p class="text-center mb-5">Registra y administra los tutores responsables de cada niño.</p>
    </div>
</section>

<!-- Sección de Actividades -->
<section id="actividades" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Actividades</h2>
        <p class="text-center mb-5">Crea y gestiona actividades educativas y recreativas para los niños.</p>
    </div>
</section>

<!-- Footer -->
<footer class="bg-primary text-white py-4 mt-5">
    <div class="container text-center">
        &copy; 2025 Guardería Sonrisas. Todos los derechos reservados.
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
