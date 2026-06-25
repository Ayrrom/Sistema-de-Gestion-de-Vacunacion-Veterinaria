<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinaria Uncaus — Iniciar Sesión</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 w-full max-w-md px-10 py-10">

        <div class="flex flex-col items-center mb-8">
            <div class="bg-blue-600 rounded-2xl p-4 mb-4">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4.5 11a2.5 2.5 0 100-5 2.5 2.5 0 000 5zm15 0a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM12 7a2 2 0 100-4 2 2 0 000 4zm-5.5 8.5a2 2 0 100-4 2 2 0 000 4zm11 0a2 2 0 100-4 2 2 0 000 4zm-5.5 2a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Veterinaria Uncaus</h1>
            <p class="text-gray-500 text-sm mt-1">Sistema de Gestión Veterinaria</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">DNI</label>
                <input type="number" name="dni" value="{{ old('dni') }}"
                       placeholder="Ingrese su DNI"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('dni') border-red-400 @enderror">
                @error('dni')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Contraseña</label>
                <input type="password" name="clave"
                       placeholder="Ingrese su contraseña"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-colors text-sm">
                Iniciar Sesión
            </button>
        </form>
    </div>

</body>
</html>
