@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-red-100 to-orange-100 py-10 px-6">

    <h1 class="text-center text-4xl font-extrabold mb-10" style="color:#ff6f61;">
        Editar Tipo de Actividad
    </h1>

    <div class="max-w-lg mx-auto">

        <div class="bg-white/90 backdrop-blur shadow-xl rounded-2xl p-8 border border-white/60">

            <!-- Errores -->
            @if($errors->any())
                <div class="bg-red-100 text-red-700 border border-red-300 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tipos-actividad.update', $tipo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Input nombre -->
                <div class="mb-6">
                    <label for="nombre" class="block font-semibold text-gray-700 mb-1">
                        Nombre
                    </label>
                    <input 
                        type="text" 
                        name="nombre" 
                        id="nombre"
                        value="{{ old('nombre', $tipo->nombre) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none shadow-sm"
                    >
                </div>

                <!-- Botones -->
                <div class="flex items-center justify-between mt-6">

                    <a href="{{ route('tipos-actividad.index') }}"
                        class="px-5 py-2 bg-gray-500 text-white rounded-xl shadow hover:bg-gray-600 transition">
                        Volver
                    </a>

                    <button type="submit"
                        class="px-5 py-2 bg-green-500 text-white rounded-xl shadow hover:bg-green-600 transition">
                        Guardar Cambios
                    </button>

                </div>

            </form>
        </div>

    </div>

</div>

@endsection
