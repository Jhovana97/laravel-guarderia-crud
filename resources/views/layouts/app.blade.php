<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardería</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100"> 

<!-- Navbar general -->
<nav class="bg-gray-800 text-white shadow">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('ninos.index') }}" class="text-xl font-bold">Guardería</a>
        <div class="space-x-4">
            <a href="{{ route('ninos.index') }}" class="hover:text-yellow-400">Niños</a>
            <a href="{{ route('tipos-actividad.index') }}" class="hover:text-yellow-400">Tipos Actividad</a>
            <a href="{{ route('actividades.index') }}" class="hover:text-yellow-400">Actividades</a>
            <a href="{{ route('tutores.index') }}" class="hover:text-yellow-400">Tutores</a>
        </div>
    </div>
</nav> 

<!-- Contenido dinámico -->
<div class="container mx-auto px-4 py-6">
    @yield('content')
</div>

</body>
</html>