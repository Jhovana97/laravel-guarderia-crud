@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-red-100 to-orange-100 py-10 px-6">

    <h1 class="text-center text-4xl font-extrabold mb-10" style="color:#ff6f61;">
        Editar Actividad
    </h1>

    <div class="max-w-lg mx-auto">

        <div class="bg-white/90 backdrop-blur border border-white/50 shadow-xl rounded-2xl p-6">

            <!-- Errores -->
            @if ($errors->any())
                <div class="mb-6 bg-red-100 text-red-700 border border-red-300 rounded-xl p-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('actividades.update', $actividad->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Niño -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">Niño</label>
                    <select name="nino_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
                        @foreach ($ninos as $nino)
                            <option value="{{ $nino->id }}" @if ($nino->id == $actividad->nino_id) selected @endif>
                                {{ $nino->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tipo de Actividad -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">Tipo de Actividad</label>
                    <select name="tipo_actividad_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo->id }}" @if ($tipo->id == $actividad->tipo_actividad_id) selected @endif>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Fecha -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">Fecha</label>
                    <input type="date" name="fecha" value="{{ $actividad->fecha }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
                </div>

                <!-- Descripción -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">Descripción</label>
                    <textarea name="descripcion"
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        rows="4">{{ $actividad->descripcion }}</textarea>
                </div>

                <!-- Botones -->
                <div class="flex justify-between mt-6">
                    <a href="{{ route('actividades.index') }}"
                        class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-xl shadow transition">
                        Cancelar
                    </a>

                    <button type="submit"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl shadow transition">
                        Actualizar
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection
