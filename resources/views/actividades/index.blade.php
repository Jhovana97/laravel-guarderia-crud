@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-red-100 to-orange-100 py-10 px-6">

    <h1 class="text-center text-4xl font-extrabold mb-10" style="color:#ff6f61;">
        Lista de Actividades
    </h1>

    <div class="max-w-6xl mx-auto">

        <!-- Botón registrar -->
        <div class="text-right mb-6">
            <a href="{{ route('actividades.create') }}"
                class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-5 rounded-xl shadow-lg transition transform hover:scale-[1.03]">
                ➕ Registrar Actividad
            </a>
        </div>

        <!-- Mensaje de éxito -->
        @if (session('success'))
            <div class="bg-green-100 text-green-800 border border-green-300 px-4 py-3 rounded-xl mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabla -->
        <div class="bg-white/90 backdrop-blur border border-white/40 rounded-2xl shadow-xl overflow-hidden">

            <table class="w-full border-collapse">
                <thead class="text-white" style="background:#ff6f61;">
                    <tr>
                        <th class="py-3 px-4 text-left font-semibold">Niño</th>
                        <th class="py-3 px-4 text-left font-semibold">Tipo Actividad</th>
                        <th class="py-3 px-4 text-left font-semibold">Fecha</th>
                        <th class="py-3 px-4 text-left font-semibold">Descripción</th>
                        <th class="py-3 px-4 text-center font-semibold w-40">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($actividades as $actividad)
                    <tr class="border-b hover:bg-pink-50 transition">
                        <td class="py-3 px-4">{{ $actividad->nino->nombre }}</td>
                        <td class="py-3 px-4">{{ $actividad->tipoActividad->nombre }}</td>
                        <td class="py-3 px-4">{{ $actividad->fecha }}</td>
                        <td class="py-3 px-4">{{ $actividad->descripcion ?? '---' }}</td>

                        <td class="py-3 px-4 text-center">
                            <div class="flex items-center justify-center space-x-2">

                                <a href="{{ route('actividades.show', $actividad->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg shadow text-sm">
                                    Ver
                                </a>

                                <a href="{{ route('actividades.edit', $actividad->id) }}"
                                    class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded-lg shadow text-sm">
                                    Editar
                                </a>

                                <form action="{{ route('actividades.destroy', $actividad->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('¿Eliminar actividad?')">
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
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
