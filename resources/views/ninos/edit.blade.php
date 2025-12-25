@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 py-10">
    <div class="max-w-2xl mx-auto bg-white/90 backdrop-blur shadow-xl rounded-2xl p-8 border border-white/50">

        <h1 class="text-3xl font-extrabold mb-8 text-purple-700 text-center">
            Editar Niño
        </h1>

        <form action="{{ route('ninos.update', $nino->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div>
                <label class="block font-semibold text-purple-700 mb-1">Nombre:</label>
                <input 
                    type="text" 
                    name="nombre"
                    value="{{ old('nombre', $nino->nombre) }}"
                    required
                    class="w-full border border-purple-300 rounded-xl px-4 py-2 focus:ring-purple-500 focus:border-purple-500 shadow-sm"
                >
                @error('nombre')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Fecha -->
            <div>
                <label class="block font-semibold text-purple-700 mb-1">Fecha de nacimiento:</label>
                <input 
                    type="date" 
                    name="fecha_nacimiento"
                    value="{{ old('fecha_nacimiento', $nino->fecha_nacimiento) }}"
                    required
                    class="w-full border border-purple-300 rounded-xl px-4 py-2 focus:ring-purple-500 focus:border-purple-500 shadow-sm"
                >
                @error('fecha_nacimiento')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tutor -->
            <div>
                <label class="block font-semibold text-purple-700 mb-1">Tutor:</label>
                <select 
                    name="tutor_id" 
                    required
                    class="w-full border border-purple-300 rounded-xl px-4 py-2 bg-white focus:ring-purple-500 focus:border-purple-500 shadow-sm"
                >
                    @foreach($tutores as $t)
                        <option value="{{ $t->id }}" {{ $t->id == $nino->tutor_id ? 'selected' : '' }}>
                            {{ $t->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('tutor_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botón -->
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-3 rounded-xl shadow-lg transform hover:scale-[1.03] transition-all"
            >
                Actualizar
            </button>
        </form>
    </div>
</div>
@endsection
