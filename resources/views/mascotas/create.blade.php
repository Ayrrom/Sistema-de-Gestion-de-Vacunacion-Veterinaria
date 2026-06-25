@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold text-gray-900 mb-1">Añadir Nuevo Paciente</h1>
<p class="text-gray-500 text-sm mb-6">Busque el propietario por DNI para continuar</p>

{{-- Paso 1: buscar propietario --}}
<div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
    <form method="GET" action="{{ route('mascotas.create') }}" class="flex gap-3 items-end">
        <div class="flex-1 max-w-md">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                DNI del Propietario <span class="text-red-500">*</span>
            </label>
            <input type="number" name="dni_propietario" value="{{ request('dni_propietario') }}"
                   placeholder="Ingrese DNI del propietario"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <button type="submit"
                class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
            </svg>
            Buscar
        </button>
    </form>

    @if(session('error'))
        <p class="mt-3 text-sm text-red-500">{{ session('error') }}</p>
    @endif

    @if(request('dni_propietario') && !$propietario)
        <p class="mt-3 text-sm text-red-500">
            No se encontró ningún propietario con DNI {{ request('dni_propietario') }}.
            <a href="{{ route('propietarios.create') }}" class="underline text-blue-600">Registrar nuevo propietario</a>
        </p>
    @endif
</div>

{{-- Paso 2: formulario mascota --}}
@if($propietario)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-center gap-3">
        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <div>
            <p class="font-semibold text-blue-800 text-sm">{{ $propietario->Nombre }}</p>
            <p class="text-blue-600 text-xs">DNI: {{ $propietario->dni }} · {{ $propietario->Localidad }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('mascotas.store') }}">
        @csrf
        <input type="hidden" name="Propietario_dni" value="{{ $propietario->dni }}">

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" name="Nombre" value="{{ old('Nombre') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Especie <span class="text-red-500">*</span></label>
                    <select name="Especie" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Perro">Perro</option>
                        <option value="Gato">Gato</option>
                        <option value="Ave">Ave</option>
                        <option value="Conejo">Conejo</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Raza <span class="text-red-500">*</span></label>
                    <input type="text" name="Raza" value="{{ old('Raza') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sexo <span class="text-red-500">*</span></label>
                    <select name="Sexo" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Macho">Macho</option>
                        <option value="Hembra">Hembra</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Edad <span class="text-red-500">*</span></label>
                    <input type="text" name="Edad" value="{{ old('Edad') }}" placeholder="Ej: 3 años" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Peso <span class="text-red-500">*</span></label>
                    <input type="text" name="Peso" value="{{ old('Peso') }}" placeholder="Ej: 5.2 kg" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tipo de Pelaje <span class="text-red-500">*</span></label>
                    <input type="text" name="TipoPelaje" value="{{ old('TipoPelaje') }}" placeholder="Ej: Corto, Largo" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Procedencia <span class="text-red-500">*</span></label>
                    <input type="text" name="Procedencia" value="{{ old('Procedencia') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Fecha de Nacimiento</label>
                    <input type="date" name="fechaDeNacimiento" value="{{ old('fechaDeNacimiento') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Color</label>
                    <input type="text" name="Color" value="{{ old('Color') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Señas Particulares</label>
                <input type="text" name="SeñasParticulares" value="{{ old('SeñasParticulares') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="Castrado" id="Castrado" class="rounded">
                <label for="Castrado" class="text-sm font-medium text-gray-700">Castrado/a</label>
            </div>

        </div>

        <div class="mt-4 flex justify-end gap-3">
            <a href="{{ route('pacientes.index') }}"
               class="px-6 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
                Guardar Paciente
            </button>
        </div>
    </form>
@endif

@endsection
