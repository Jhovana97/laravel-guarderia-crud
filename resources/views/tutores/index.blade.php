@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-red-100 to-orange-100 py-10 px-6">

    <h1 class="text-4xl font-extrabold text-center mb-10" style="color:#ff6f61;">
        Lista de Tutores
    </h1>

    <div class="max-w-4xl mx-auto">

        <!-- Botón registrar -->
        <div class="text-right mb-6">
            <a href="{{ route('tutores.create') }}"
                class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-5 rounded-xl shadow-lg transition transform hover:scale-[1.03]">
                ➕ Registrar Tutor
            </a>
        </div>

        <!-- Mensaje de éxito -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 border border-green-300 px-4 py-3 rounded-xl mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabla -->
        <div class="bg-white/90 backdrop-blur border border-white/40 rounded-2xl shadow-xl overflow-hidden">

            <table class="w-full border-collapse">
                <thead class="text-white" style="background:#ff6f61;">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold">Nombre</th>
                        <th class="py-3 px-4 text-left font-semibold">Teléfono</th>
                        <th class="py-3 px-4 text-left font-semibold">direccion</th>
                        <th class="py-3 px-4 text-left font-semibold">correo electronico</th>
                        <th class="py-3 px-4 text-center font-semibold w-40">Acciones</th>
                        
                    </tr>
                </thead>

                <tbody>
                    @forelse($tutores as $tutor)
                    <tr class="border-b hover:bg-pink-50 transition">
                        <td class="py-3 px-4">{{ $tutor->nombre }}</td>
                        <td class="py-3 px-4">{{ $tutor->telefono }}</td>
                        <td class="py-3 px-4">{{ $tutor->direccion }}</td>
                        <td class="py-3 px-4">{{ $tutor->correo_electronico }}</td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex items-center justify-center space-x-2">

                                <a href="{{ route('tutores.edit', $tutor->id) }}"
                                    class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded-lg shadow text-sm">
                                    Editar
                                </a>

                                <form action="{{ route('tutores.destroy', $tutor->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('¿Eliminar tutor?')">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg shadow text-sm">
                                        Eliminar
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-6 text-gray-500">
                                No hay tutores registrados aún.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
