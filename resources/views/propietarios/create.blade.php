@extends('layouts.app')

@section('content')

<a href="{{ route('propietarios.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Volver a propietarios
</a>

<h1 class="text-2xl font-bold text-gray-900 mb-1">Nuevo Propietario</h1>
<p class="text-gray-500 text-sm mb-6">Complete los datos del propietario</p>

<form method="POST" action="{{ route('propietarios.store') }}">
    @csrf
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">DNI <span class="text-red-500">*</span></label>
                <input type="number" name="dni" value="{{ old('dni') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('dni') border-red-400 @enderror">
                @error('dni')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre completo <span class="text-red-500">*</span></label>
                <input type="text" name="Nombre" value="{{ old('Nombre') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Teléfono <span class="text-red-500">*</span></label>
                <input type="text" name="Telefono" value="{{ old('Telefono') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Localidad <span class="text-red-500">*</span></label>
                <input type="text" name="Localidad" value="{{ old('Localidad') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Calle <span class="text-red-500">*</span></label>
                <input type="text" name="Calle" value="{{ old('Calle') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Altura / Número <span class="text-red-500">*</span></label>
                <input type="text" name="Altura" value="{{ old('Altura') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <div class="mt-4 flex justify-end gap-3">
        <a href="{{ route('propietarios.index') }}"
           class="px-6 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
            Cancelar
        </a>
        <button type="submit"
                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
            Guardar Propietario
        </button>
    </div>
</form>

@endsection
