@extends('layouts.app')

@section('content')

<a href="{{ route('pacientes.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Volver a la lista
</a>

<h1 class="text-2xl font-bold text-gray-900 mb-1">Detalles del Paciente</h1>
<p class="text-gray-500 text-sm mb-6">Información completa del paciente y su propietario</p>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="font-bold text-gray-900 text-lg mb-5">Información del Paciente</h2>
        <div class="grid grid-cols-2 gap-y-5 gap-x-8">
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Nombre</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Nombre }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Especie</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Especie }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Raza</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Raza }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Sexo</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Sexo }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Edad</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Edad }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Peso</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Peso }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Tipo de Pelaje</p>
                <p class="text-gray-900 font-medium">{{ $mascota->TipoPelaje }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Fecha de Nacimiento</p>
                <p class="text-gray-900 font-medium">{{ $mascota->fechaDeNacimiento ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Castrado</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Castrado ? 'Sí' : 'No' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Color</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Color ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Procedencia</p>
                <p class="text-gray-900 font-medium">{{ $mascota->Procedencia }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-0.5">Señas Particulares</p>
                <p class="text-gray-900 font-medium">{{ $mascota->SeñasParticulares ?? '—' }}</p>
            </div>
        </div>

        @if($mascota->propietario)
            <div class="mt-6 pt-5 border-t border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm mb-3">Propietario</h3>
                <div class="grid grid-cols-2 gap-y-3 gap-x-8 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs">Nombre</p>
                        <p class="text-gray-800">{{ $mascota->propietario->Nombre }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">DNI</p>
                        <p class="text-gray-800">{{ $mascota->propietario->dni }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Teléfono</p>
                        <p class="text-gray-800">{{ $mascota->propietario->Telefono }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Dirección</p>
                        <p class="text-gray-800">{{ $mascota->propietario->Calle }} {{ $mascota->propietario->Altura }}, {{ $mascota->propietario->Localidad }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="font-bold text-gray-900 mb-4">Acciones</h2>
            <div class="space-y-3">
                <a href="{{ route('fichas.index', $mascota->ID) }}"
                   class="flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-lg text-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Ver Historia Clínica
                </a>
                <a href="{{ route('fichas.create', $mascota->ID) }}"
                   class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white font-medium py-3 rounded-lg text-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Añadir Ficha Clínica
                </a>
            </div>
        </div>

        @php $ultimaFicha = $mascota->fichasClinicas->first(); @endphp
        @if($ultimaFicha)
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h2 class="font-bold text-gray-900 mb-4">Última Visita</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400">Fecha</p>
                        <p class="text-gray-800 font-medium">
                            {{ \Carbon\Carbon::parse($ultimaFicha->fecha_consulta)->translatedFormat('d \d\e F, Y') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Estado</p>
                        @php
                            $colors = ['Saludable'=>'bg-green-100 text-green-700','En tratamiento'=>'bg-yellow-100 text-yellow-700','Revisión'=>'bg-purple-100 text-purple-700'];
                            $c = $colors[$mascota->Estado] ?? 'bg-gray-100 text-gray-600';
                        @endphp
                        <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full {{ $c }}">
                            {{ $mascota->Estado }}
                        </span>
                    </div>
                </div>
            </div>
        @endif
    </div>

</div>

@endsection
