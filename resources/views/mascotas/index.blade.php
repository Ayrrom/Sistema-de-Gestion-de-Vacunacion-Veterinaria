@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Últimos Pacientes Atendidos</h1>
    <p class="text-gray-500 text-sm mt-1">Historial reciente de consultas veterinarias</p>
</div>

<form method="GET" action="{{ route('pacientes.index') }}" class="mb-6">
    <div class="relative w-80">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
        </svg>
        <input type="text" name="buscar" value="{{ request('buscar') }}"
               placeholder="Buscar paciente..."
               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
</form>

@if($mascotas->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <p class="text-lg">No hay pacientes registrados aún.</p>
        <a href="{{ route('mascotas.create') }}" class="mt-4 inline-block bg-green-500 text-white px-6 py-2 rounded-lg text-sm hover:bg-green-600 transition-colors">
            + Añadir primer paciente
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($mascotas as $mascota)
            @php
                $ultimaFicha = $mascota->fichasClinicas->first();
                $estadoColors = [
                    'Saludable'      => 'bg-green-100 text-green-700',
                    'En tratamiento' => 'bg-yellow-100 text-yellow-700',
                    'Revisión'       => 'bg-purple-100 text-purple-700',
                ];
                $badgeClass = $estadoColors[$mascota->Estado] ?? 'bg-gray-100 text-gray-600';
            @endphp
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">{{ $mascota->Nombre }}</h3>
                        <p class="text-gray-500 text-sm">{{ $mascota->Especie }} • {{ $mascota->Raza }}</p>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $badgeClass }}">
                        {{ $mascota->Estado }}
                    </span>
                </div>

                <div class="space-y-1.5 mb-4">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $mascota->propietario->Nombre ?? '—' }}
                    </div>
                    @if($ultimaFicha)
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Última visita: {{ \Carbon\Carbon::parse($ultimaFicha->fecha_consulta)->format('d/m/Y') }}
                        </div>
                    @endif
                </div>

                <a href="{{ route('mascotas.show', $mascota->ID) }}"
                   class="block w-full text-center bg-blue-50 hover:bg-blue-100 text-blue-600 font-medium py-2 rounded-lg text-sm transition-colors">
                    Ver detalles
                </a>
            </div>
        @endforeach
    </div>
@endif

@endsection
