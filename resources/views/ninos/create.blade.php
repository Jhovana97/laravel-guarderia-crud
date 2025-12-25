@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-10">


<h1 class="text-3xl font-bold text-center text-pink-600 mb-8">
    ➕ Registrar Niño
</h1>

<div class="max-w-md mx-auto bg-white shadow-lg rounded-lg p-6">

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ninos.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="nombre" class="block font-semibold mb-2">Nombre</label>
            <input type="text" name="nombre" id="nombre"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                value="{{ old('nombre') }}" required>
            @error('nombre')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="fecha_nacimiento" class="block font-semibold mb-2">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                value="{{ old('fecha_nacimiento') }}" required>
            @error('fecha_nacimiento')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="tutor_id" class="block font-semibold mb-2">Tutor</label>
            <select name="tutor_id" id="tutor_id"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400"
                required>
                <option value="">Seleccione Tutor</option>
                @foreach($tutores as $t)
                    <option value="{{ $t->id }}" {{ old('tutor_id') == $t->id ? 'selected' : '' }}>{{ $t->nombre }}</option>
                @endforeach
            </select>
            @error('tutor_id')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded">
                Guardar
            </button>
        </div>

    </form>

</div>
```

</div>
@endsection
