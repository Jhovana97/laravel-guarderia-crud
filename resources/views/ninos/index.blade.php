@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-10">

<h1 class="text-3xl font-bold text-center text-pink-600 mb-6">Lista de Niños</h1>

<div class="flex justify-between mb-6">
    <div class="flex space-x-2">
        <a href="{{ route('ninos.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded">
            ➕ Registrar Niño
        </a>
        
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-x-auto">
    <table class="min-w-full bg-white shadow rounded-lg overflow-hidden">
        <thead class="bg-pink-600 text-white">
            <tr>
                <th class="px-4 py-2 text-left">Nombre</th>
                <th class="px-4 py-2 text-left">Fecha Nacimiento</th>
                <th class="px-4 py-2 text-left">Tutor</th>
                <th class="px-4 py-2 text-left">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ninos as $nino)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2">{{ $nino->nombre }}</td>
                <td class="px-4 py-2">{{ $nino->fecha_nacimiento }}</td>
                <td class="px-4 py-2">{{ $nino->tutor->nombre ?? 'Sin tutor' }}</td>
                <td class="px-4 py-2 space-x-1">
                    <a href="{{ route('ninos.show', $nino->id) }}" class="bg-blue-400 hover:bg-blue-500 text-white px-2 py-1 rounded text-sm">Ver</a>
                    <a href="{{ route('ninos.edit', $nino->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded text-sm">Editar</a>
                    <form action="{{ route('ninos.destroy', $nino->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar niño?')"
                            class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-sm">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
```

</div>
@endsection
