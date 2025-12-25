@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-red-100 to-orange-100 py-10 px-6">

    <h1 class="text-4xl font-extrabold text-center mb-8" style="color:#ff6f61;">
        Detalle de la Actividad
    </h1>

    <div class="max-w-lg mx-auto bg-white/90 backdrop-blur border border-white/50 rounded-2xl shadow-xl p-6 space-y-3">

        <p><span class="font-semibold text-gray-700">Niño:</span> {{ $actividad->nino->nombre }}</p>
        <p><span class="font-semibold text-gray-700">Tipo de Actividad:</span> {{ $actividad->tipoActividad->nombre }}</p>
        <p><span class="font-semibold text-gray-700">Fecha:</span> {{ $actividad->fecha }}</p>
        <p><span class="font-semibold text-gray-700">Descripción:</span> {{ $actividad->descripcion ?? '---' }}</p>

    </div>

    <div class="max-w-lg mx-auto mt-6 text-right">
        <a href="{{ route('actividades.index') }}"
            class="inline-block px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-xl shadow transition">
            Volver
        </a>
    </div>

</div>

@endsection
