@extends('layouts.app')

@section('content')

<a href="{{ route('mascotas.show', $mascota->ID) }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Volver a detalles del paciente
</a>

<h1 class="text-2xl font-bold text-gray-900 mb-1">Nueva Ficha Clínica</h1>
<p class="text-gray-500 text-sm mb-6">Complete la información de la consulta para <strong>{{ $mascota->Nombre }}</strong></p>

<form method="POST" action="{{ route('fichas.store', $mascota->ID) }}" class="space-y-5">
    @csrf

    {{-- Fecha y médico --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Fecha <span class="text-red-500">*</span></label>
                <input type="date" name="fecha_consulta" value="{{ date('Y-m-d') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Médico Veterinario</label>
                <input type="text" name="MedicoVeterinario" value="{{ Auth::user()->Nombre }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
            </div>
        </div>
    </div>

    {{-- Estado del paciente --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-700 text-sm uppercase tracking-wide mb-4">Estado del Paciente</h3>
        <div class="flex gap-4">
            @foreach(['Saludable', 'En tratamiento', 'Revisión'] as $estado)
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="Estado" value="{{ $estado }}"
                           {{ $mascota->Estado === $estado ? 'checked' : '' }}
                           class="text-blue-600">
                    <span class="text-sm text-gray-700">{{ $estado }}</span>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Anamnesis --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-700 text-sm uppercase tracking-wide mb-4">Anamnesis / Motivo de Consulta</h3>
        <textarea name="Anamnesis" rows="3" placeholder="Describa el motivo de la consulta..."
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('Anamnesis') }}</textarea>
    </div>

    {{-- Vacunas --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-700 text-sm uppercase tracking-wide mb-4">Vacunas</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Esquema completo</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="EsquemaCompleto" value="si" class="text-blue-600">
                        <span class="text-sm text-gray-700">Sí</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="EsquemaCompleto" value="no" class="text-blue-600">
                        <span class="text-sm text-gray-700">No</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Detalles</label>
                <input type="text" name="Vacuna" value="{{ old('Vacuna') }}" placeholder="Detalles de vacunas"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    {{-- Desparasitación --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-700 text-sm uppercase tracking-wide mb-4">Desparasitación</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Última desparasitación</label>
                <input type="date" name="UltimaDesparasitacion" value="{{ old('UltimaDesparasitacion') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    {{-- Signos vitales --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-700 text-sm uppercase tracking-wide mb-4">Signos Vitales</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Temperatura (°C)</label>
                <input type="text" name="Temperatura" value="{{ old('Temperatura') }}" placeholder="Ej: 38.5"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Pulso</label>
                <input type="text" name="Pulso" value="{{ old('Pulso') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">FC (Frecuencia Cardíaca)</label>
                <input type="text" name="FC" value="{{ old('FC') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">FR (Frecuencia Resp.)</label>
                <input type="text" name="FR" value="{{ old('FR') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">TLLC</label>
                <input type="text" name="TLLC" value="{{ old('TLLC') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Hidratación</label>
                <input type="text" name="Hidratacion" value="{{ old('Hidratacion') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    {{-- Exámenes --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-700 text-sm uppercase tracking-wide mb-4">Exámenes</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Examen Físico</label>
                <textarea name="ExamenFisico" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('ExamenFisico') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Examen Fisiológico</label>
                <textarea name="ExamenFisiologico" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('ExamenFisiologico') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Relación al Entorno</label>
                <input type="text" name="RelacionAlEntorno" value="{{ old('RelacionAlEntorno') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3 pb-6">
        <a href="{{ route('mascotas.show', $mascota->ID) }}"
           class="px-6 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
            Cancelar
        </a>
        <button type="submit"
                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
            Guardar Ficha
        </button>
    </div>

</form>

@endsection
