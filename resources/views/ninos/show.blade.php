@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 py-10 px-4">

    <h1 class="text-4xl font-extrabold text-center text-pink-700 drop-shadow mb-10">
        Detalles del Niño
    </h1>

    <div class="max-w-3xl mx-auto space-y-8">

        <!-- Tarjeta de datos -->
        <div class="bg-white/90 backdrop-blur rounded-2xl shadow-xl p-8 border border-white/60">
            <h2 class="text-2xl font-bold text-purple-700 mb-4"> Información General</h2>

            <p class="mb-3"><strong class="font-semibold text-purple-700">Nombre:</strong> {{ $nino->nombre }}</p>
            <p class="mb-3"><strong class="font-semibold text-purple-700">Fecha de nacimiento:</strong> {{ $nino->fecha_nacimiento }}</p>
            <p class="mb-3">
                <strong class="font-semibold text-purple-700">Tutor:</strong> 
                {{ $nino->tutor->nombre ?? 'Sin tutor' }}
            </p>
        </div>

        <!-- Actividades -->
        <div class="bg-white/90 backdrop-blur rounded-2xl shadow-xl p-8 border border-white/60">
            <h3 class="text-2xl font-bold text-purple-700 mb-4"> Actividades</h3>

            @if($nino->actividades->isEmpty())
                <p class="text-gray-600 italic">No hay actividades registradas.</p>
            @else
                <ul class="space-y-3">
                    @foreach($nino->actividades as $act)
                        <li class="bg-gradient-to-r from-purple-100 to-pink-100 p-3 rounded-xl shadow">
                            <span class="font-semibold text-purple-800">{{ $act->tipoActividad->nombre }}</span>  
                            <span class="text-gray-600 ml-1">({{ $act->fecha }})</span>:
                            <span class="text-gray-900">{{ $act->descripcion }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Botón volver -->
        <div class="text-center">
            <a href="{{ route('ninos.index') }}" 
                class="inline-block bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg transition transform hover:scale-[1.03]">
                Volver
            </a>
        </div>

    </div>

</div>

@endsection
