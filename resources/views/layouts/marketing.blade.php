<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MiNegocio.pe') }} - Tu negocio en línea sin complicaciones</title>
        <meta name="description" content="Crea tu tienda online en minutos. Gestión de ventas, inventario y facturación electrónica todo en un solo lugar.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Additional Styles -->
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-white">
        <!-- Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="/" class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-xl">M</span>
                            </div>
                            <span class="text-xl font-bold text-gray-900">MiNegocio<span class="text-indigo-600">.pe</span></span>
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#features" class="text-gray-600 hover:text-indigo-600 transition-colors font-medium">
                            Características
                        </a>
                        <a href="#pricing" class="text-gray-600 hover:text-indigo-600 transition-colors font-medium">
                            Precios
                        </a>
                        <a href="#faq" class="text-gray-600 hover:text-indigo-600 transition-colors font-medium">
                            FAQ
                        </a>
                    </div>

                    <!-- Auth Buttons -->
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('panel.dashboard') }}"
                               class="text-gray-600 hover:text-indigo-600 transition-colors font-medium">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="text-gray-600 hover:text-indigo-600 transition-colors font-medium">
                                Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}"
                               class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition-colors font-medium shadow-sm hover:shadow-md">
                                Crear Cuenta
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden">
                        <button type="button"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 focus:outline-none"
                                onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile menu -->
                <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2">
                    <a href="#features" class="block px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100 hover:text-indigo-600 font-medium">
                        Características
                    </a>
                    <a href="#pricing" class="block px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100 hover:text-indigo-600 font-medium">
                        Precios
                    </a>
                    <a href="#faq" class="block px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100 hover:text-indigo-600 font-medium">
                        FAQ
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-gray-600 hover:bg-gray-100 hover:text-indigo-600 font-medium">
                            Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700 font-medium text-center">
                            Crear Cuenta
                        </a>
                    @endguest
                </div>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="pt-16">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Brand -->
                    <div class="col-span-1">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-xl">M</span>
                            </div>
                            <span class="text-xl font-bold">MiNegocio<span class="text-indigo-400">.pe</span></span>
                        </div>
                        <p class="text-gray-400 text-sm">
                            Tu negocio en línea sin complicaciones. Gestiona ventas, inventario y más.
                        </p>
                    </div>

                    <!-- Product -->
                    <div>
                        <h3 class="font-semibold mb-4">Producto</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#features" class="hover:text-white transition-colors">Características</a></li>
                            <li><a href="#pricing" class="hover:text-white transition-colors">Precios</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Testimonios</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Actualizaciones</a></li>
                        </ul>
                    </div>

                    <!-- Empresa -->
                    <div>
                        <h3 class="font-semibold mb-4">Empresa</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-white transition-colors">Sobre Nosotros</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Carreras</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Contacto</a></li>
                        </ul>
                    </div>

                    <!-- Legal -->
                    <div>
                        <h3 class="font-semibold mb-4">Legal</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-white transition-colors">Términos de Servicio</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Política de Privacidad</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Cookies</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Libro de Reclamaciones</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-800 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">
                        © {{ date('Y') }} MiNegocio.pe. Todos los derechos reservados.
                    </p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Additional Scripts -->
        @stack('scripts')
    </body>
</html>
