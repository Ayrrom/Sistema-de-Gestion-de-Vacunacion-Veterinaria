@extends('layouts.app')

@section('content')

<a href="{{ route('mascotas.show', $mascota->ID) }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Volver a detalles del paciente
</a>

<div class="flex items-start justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Historia Clínica</h1>
        <p class="text-gray-500 text-sm mt-1">Registro completo de consultas del paciente <strong>{{ $mascota->Nombre }}</strong></p>
    </div>
    <a href="{{ route('fichas.create', $mascota->ID) }}"
       class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nueva Ficha
    </a>
</div>

@if($fichas->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <p class="text-lg">No hay fichas clínicas registradas para este paciente.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($fichas as $index => $ficha)
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-1">
                            <h3 class="font-bold text-gray-900 text-lg">
                                {{ $ficha->fecha_consulta ? \Carbon\Carbon::parse($ficha->fecha_consulta)->translatedFormat('j \d\e F \d\e Y') : 'Sin fecha' }}
                            </h3>
                            <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-0.5 rounded-full">
                                Ficha #{{ $fichas->count() - $index }}
                            </span>
                        </div>
                        @if($ficha->MedicoVeterinario)
                            <p class="text-gray-500 text-sm mb-3">Dr/a. {{ $ficha->MedicoVeterinario }}</p>
                        @endif

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 text-sm">
                            @if($ficha->Anamnesis)
                                <div>
                                    <span class="text-gray-400">Motivo:</span>
                                    <span class="text-gray-700 ml-1">{{ $ficha->Anamnesis }}</span>
                                </div>
                            @endif
                            @if($ficha->Temperatura)
                                <div>
                                    <span class="text-gray-400">Temperatura:</span>
                                    <span class="text-gray-700 ml-1">{{ $ficha->Temperatura }}°C</span>
                                </div>
                            @endif
                            @if($ficha->Pulso)
                                <div>
                                    <span class="text-gray-400">Pulso:</span>
                                    <span class="text-gray-700 ml-1">{{ $ficha->Pulso }}</span>
                                </div>
                            @endif
                            @if($ficha->FC)
                                <div>
                                    <span class="text-gray-400">FC:</span>
                                    <span class="text-gray-700 ml-1">{{ $ficha->FC }}</span>
                                </div>
                            @endif
                            @if($ficha->Vacuna)
                                <div>
                                    <span class="text-gray-400">Vacuna:</span>
                                    <span class="text-gray-700 ml-1">{{ $ficha->Vacuna }}</span>
                                </div>
                            @endif
                            @if(!is_null($ficha->EsquemaCompleto))
                                <div>
                                    <span class="text-gray-400">Esquema vacunal:</span>
                                    <span class="text-gray-700 ml-1">{{ $ficha->EsquemaCompleto ? 'Completo' : 'Incompleto' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
