@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-red-100 to-orange-100 py-10 px-6">

    <h1 class="text-center text-4xl font-extrabold mb-10" style="color:#ff6f61;">
        Registrar Nuevo Tipo de Actividad
    </h1>

    <div class="max-w-md mx-auto">

        <div class="bg-white/90 p-6 rounded-2xl shadow-xl border border-white/50 backdrop-blur">

            <!-- Errores -->
            @if($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 border border-red-300 rounded-xl p-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tipos-actividad.store') }}" method="POST">
                @csrf

                <!-- Campo nombre -->
                <div class="mb-5">
                    <label class="block font-semibold mb-1 text-gray-700" for="nombre">
                        Nombre
                    </label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        required
                    >
                </div>

                <!-- Botones -->
                <div class="flex justify-between mt-6">

                    <a href="{{ route('tipos-actividad.index') }}"
                        class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-xl shadow transition">
                        Volver
                    </a>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl shadow transition">
                        Guardar Tipo
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection
