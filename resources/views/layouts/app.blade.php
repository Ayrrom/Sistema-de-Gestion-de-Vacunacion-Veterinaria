<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinaria Uncaus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white border-b border-gray-200 px-6 py-3">
        <div class="flex items-center justify-between max-w-7xl mx-auto">

            <div class="flex items-center gap-6">
                <a href="{{ route('pacientes.index') }}" class="flex items-center gap-2">
                    <div class="bg-blue-600 rounded-xl p-2">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4.5 11a2.5 2.5 0 100-5 2.5 2.5 0 000 5zm15 0a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM12 7a2 2 0 100-4 2 2 0 000 4zm-5.5 8.5a2 2 0 100-4 2 2 0 000 4zm11 0a2 2 0 100-4 2 2 0 000 4zm-5.5 2a3 3 0 100-6 3 3 0 000 6z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-900 text-sm hidden sm:block">Veterinaria Uncaus</span>
                </a>

                <div class="flex items-center gap-2">
                    <a href="{{ route('pacientes.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                              {{ request()->routeIs('pacientes.index') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:text-gray-900' }}">
                        Pacientes
                    </a>
                    <a href="{{ route('propietarios.index') }}"
                       class="flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium transition-colors
                              {{ request()->routeIs('propietarios.*') ? 'bg-blue-600 text-white' : 'text-gray-600 hover:text-gray-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Propietarios
                    </a>
                    <a href="{{ route('mascotas.create') }}"
                       class="flex items-center gap-1.5 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Añadir Paciente
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600">Veterinario {{ Auth::user()->Nombre }}</span>
                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                    <span class="text-white text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->Nombre, 0, 1)) }}{{ strtoupper(substr(strstr(Auth::user()->Nombre, ' '), 1, 1)) }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="text-xs text-gray-400 hover:text-red-500 transition-colors">Salir</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
