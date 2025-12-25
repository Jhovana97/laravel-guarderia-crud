@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-red-100 to-orange-100 py-10 px-6">

    <h1 class="text-4xl font-extrabold text-center mb-10" style="color:#ff6f61;">
        ➕ Registrar Tutor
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

            <form action="{{ route('tutores.store') }}" method="POST">
                @csrf

                <!-- Nombre -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
                </div>

                <!-- Teléfono -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" value="{{ old('telefono') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
                </div>

                <!-- Dirección -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">direccion</label>
                    <input type="text" name="direccion" value="{{ old('direccion') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
                </div>

                <!-- Correo Electrónico -->
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-1">correo electronico</label>
                    <input type="text" name="correo_electronico" value="{{ old('correo_electronico') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
                </div>

                <!-- Botones -->
                <div class="flex justify-between mt-6">
                    <a href="{{ route('tutores.index') }}"
                        class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-xl shadow transition">
                        Cancelar
                    </a>

                    <button type="submit"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl shadow transition">
                        Guardar Tutor
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection
