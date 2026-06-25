@extends('layouts.app')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Propietarios Registrados</h1>
        <p class="text-gray-500 text-sm mt-1">Lista de propietarios y sus mascotas</p>
    </div>
    <a href="{{ route('propietarios.create') }}"
       class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Añadir Propietario
    </a>
</div>

<form method="GET" action="{{ route('propietarios.index') }}" class="mb-6">
    <div class="relative w-80">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
        </svg>
        <input type="text" name="buscar" value="{{ request('buscar') }}"
               placeholder="Buscar por DNI..."
               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
</form>

@if($propietarios->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <p class="text-lg">No hay propietarios registrados.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($propietarios as $propietario)
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <h3 class="font-bold text-gray-900 text-base mb-1">{{ $propietario->Nombre }}</h3>
                <div class="space-y-1 text-sm text-gray-600 mb-4">
                    <p><span class="text-gray-400">DNI:</span> {{ $propietario->dni }}</p>
                    <p><span class="text-gray-400">Localidad:</span> {{ $propietario->Localidad }}</p>
                    <p><span class="text-gray-400">Teléfono:</span> {{ $propietario->Telefono }}</p>
                    <p><span class="text-gray-400">Dirección:</span> {{ $propietario->Calle }} {{ $propietario->Altura }}</p>
                    <p><span class="text-gray-400">Mascotas:</span> {{ $propietario->mascotas_count }}</p>
                </div>
                <a href="{{ route('propietarios.show', $propietario->dni) }}"
                   class="block w-full text-center bg-blue-50 hover:bg-blue-100 text-blue-600 font-medium py-2 rounded-lg text-sm transition-colors">
                    Ver detalles
                </a>
            </div>
        @endforeach
    </div>
@endif

@endsection
