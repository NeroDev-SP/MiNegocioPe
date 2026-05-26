<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MiNegocioPe') }} - Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-gray-800 text-white">
            <div class="p-6">
                <h1 class="text-xl font-bold">{{ auth()->user()->store->name ?? 'MiNegocioPe' }}</h1>
                <p class="text-sm text-gray-400 mt-1">{{ auth()->user()->name }}</p>
            </div>
            <nav class="mt-6">
                <a href="{{ route('panel.dashboard') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('panel.dashboard') ? 'bg-gray-700' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('panel.orders.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('panel.orders.*') ? 'bg-gray-700' : '' }}">
                    Pedidos
                </a>
                <a href="{{ route('panel.payments.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('panel.payments.*') ? 'bg-gray-700' : '' }}">
                    Pagos
                </a>
                <a href="{{ route('panel.receipts.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('panel.receipts.*') ? 'bg-gray-700' : '' }}">
                    Boletas
                </a>
                <a href="{{ route('panel.activity.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('panel.activity.*') ? 'bg-gray-700' : '' }}">
                    Actividad
                </a>
                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('panel.errors.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('panel.errors.*') ? 'bg-gray-700' : '' }}">
                        ⚠️ Errores
                    </a>
                @endif
            </nav>
            <div class="mt-auto p-6">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-gray-400 hover:text-white">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-8 overflow-x-auto">
            <x-toast />
            {{ $slot }}
        </main>
    </div>
</body>
</html>

