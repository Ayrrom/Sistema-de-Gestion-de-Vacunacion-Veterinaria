@extends('layouts.app')

@section('content')

<a href="{{ route('propietarios.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Volver a la lista
</a>

<h1 class="text-2xl font-bold text-gray-900 mb-1">Detalles del Propietario</h1>
<p class="text-gray-500 text-sm mb-6">Información del propietario y sus mascotas</p>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="font-bold text-gray-900 text-lg mb-5">Información del Propietario</h2>
        <div class="space-y-4 text-sm">
            <div>
                <p class="text-xs text-gray-400">DNI</p>
                <p class="text-gray-900 font-medium">{{ $propietario->dni }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Nombre Completo</p>
                <p class="text-gray-900 font-medium">{{ $propietario->Nombre }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Dirección</p>
                <p class="text-gray-900 font-medium">{{ $propietario->Calle }} {{ $propietario->Altura }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Localidad</p>
                <p class="text-gray-900 font-medium">{{ $propietario->Localidad }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Teléfonos</p>
                <p class="text-gray-900 font-medium">{{ $propietario->Telefono }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-gray-900 text-lg">Mascotas</h2>
            <a href="{{ route('mascotas.create', ['dni_propietario' => $propietario->dni]) }}"
               class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg transition-colors">
                + Añadir
            </a>
        </div>

        @if($propietario->mascotas->isEmpty())
            <p class="text-gray-400 text-sm">Este propietario no tiene mascotas registradas.</p>
        @else
            <div class="space-y-3">
                @foreach($propietario->mascotas as $mascota)
                    @php
                        $ultimaFicha = $mascota->fichasClinicas->first();
                        $colors = ['Saludable'=>'bg-green-100 text-green-700','En tratamiento'=>'bg-yellow-100 text-yellow-700','Revisión'=>'bg-purple-100 text-purple-700'];
                        $c = $colors[$mascota->Estado] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <a href="{{ route('mascotas.show', $mascota->ID) }}"
                       class="block border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between mb-1">
                            <p class="font-semibold text-gray-900 text-sm">{{ $mascota->Nombre }}</p>
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $c }}">{{ $mascota->Estado }}</span>
                        </div>
                        <p class="text-gray-500 text-xs">{{ $mascota->Especie }} • {{ $mascota->Raza }}</p>
                        @if($ultimaFicha)
                            <p class="text-gray-400 text-xs mt-1">
                                Última visita: {{ \Carbon\Carbon::parse($ultimaFicha->fecha_consulta)->format('d/m/Y') }}
                            </p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>

</div>

@endsection
