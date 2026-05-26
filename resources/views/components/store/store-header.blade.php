@props(['store', 'categories' => []])

{{-- Header en 3 Capas - Diseño según referencia --}}
<header x-data="{ 
    scrolled: false,
    mobileMenuOpen: false,
    productosOpen: false,
    categoriasOpen: false,
    init() {
        window.addEventListener('scroll', () => {
            this.scrolled = window.scrollY > 50;
        });
    }
}" class="fixed w-full top-0 z-50 bg-white transition-all duration-300">

    {{-- CAPA 1: Top Bar (Redes Sociales + Idioma/Moneda) --}}
    <div x-show="!scrolled" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" class="hidden lg:block bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-10 text-sm">
                {{-- Izquierda: Redes Sociales con underline de color --}}
                <div class="flex items-center gap-6">
                    @if($store->instagram_url)
                        <a href="{{ $store->instagram_url }}" target="_blank" rel="noopener"
                            class="group flex items-center gap-2 text-gray-600 hover:text-pink-600 transition relative pb-1">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                            <span>Nuestro Instagram</span>
                            {{-- Línea naranja difuminada al hover --}}
                            <span
                                class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-pink-500 to-orange-500 group-hover:w-full transition-all duration-300 ease-out shadow-sm"></span>
                        </a>
                    @endif

                    @if($store->facebook_url)
                        <a href="{{ $store->facebook_url }}" target="_blank" rel="noopener"
                            class="group flex items-center gap-2 text-gray-600 hover:text-blue-600 transition relative pb-1">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                            <span>Nuestro Facebook</span>
                            {{-- Línea azul difuminada al hover --}}
                            <span
                                class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-400 group-hover:w-full transition-all duration-300 ease-out shadow-sm"></span>
                        </a>
                    @endif
                </div>

                {{-- Derecha: Idioma/Moneda --}}
                <div class="flex items-center gap-4 text-gray-600 text-xs">
                    <span class="flex items-center gap-1">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                        </svg>
                        <span>Español</span>
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $store->currency }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- CAPA 2: Header Principal con Navegación --}}
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-full mx-auto px-8 sm:px-12 lg:px-16">
            <div class="flex justify-between items-center h-16">

                {{-- Izquierda: Navegación (Desktop) / Hamburguesa (Mobile) --}}
                <div class="flex items-center">
                    {{-- Mobile: Hamburguesa --}}
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    {{-- Desktop: Navegación Principal --}}
                    <nav class="hidden lg:flex items-center gap-5">
                        <a href="/" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">
                            Home
                        </a>

                        {{-- Productos con dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center gap-1 text-sm font-medium text-gray-700 hover:text-indigo-600 transition">
                                <span>Productos</span>
                                <svg class="h-4 w-4 transition-transform" :class="{'rotate-180': open}" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            {{-- Dropdown Productos --}}
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50"
                                style="display: none;">
                                <a href="/catalog"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    Todos los Productos
                                </a>
                                <a href="/catalog?featured=1"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    Destacados
                                </a>
                            </div>
                        </div>

                        {{-- Categorías con dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center gap-1 text-sm font-medium text-gray-700 hover:text-indigo-600 transition">
                                <span>Categorías</span>
                                <svg class="h-4 w-4 transition-transform" :class="{'rotate-180': open}" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            {{-- Dropdown Categorías --}}
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50"
                                style="display: none;">
                                @if(count($categories) > 0)
                                    @foreach($categories as $category)
                                        <a href="/catalog?category={{ $category->id }}"
                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                @else
                                    <div class="px-4 py-2 text-sm text-gray-500">
                                        Sin categorías
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($store->plan && $store->plan->code !== 'free' && $store->about && $store->about->is_published)
                            <a href="/about" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">
                                Sobre Nosotros
                            </a>
                        @endif

                        <a href="/contact" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">
                            Contacto
                        </a>
                    </nav>
                </div>

                {{-- Centro: Logo + Nombre (PROTAGONISTA) --}}
                <div class="absolute left-1/2 transform -translate-x-1/2">
                    <a href="/" class="flex items-center gap-3 group">
                        @if($store->hasLogo())
                            @if(optional($store->settings)->logo)
                                <img src="{{ Storage::url($store->settings->logo) }}" alt="{{ $store->name }}" loading="eager"
                                    decoding="async"
                                    class="h-10 w-10 rounded-full object-cover shadow-sm group-hover:shadow-md transition">
                            @elseif($store->logo_path)
                                <img src="{{ Storage::url($store->logo_path) }}" alt="{{ $store->name }}" loading="eager"
                                    decoding="async"
                                    class="h-10 w-10 rounded-full object-cover shadow-sm group-hover:shadow-md transition">
                            @elseif($store->logo_image)
                                <img src="{{ asset('storage/' . $store->logo_image) }}" alt="{{ $store->name }}" loading="eager"
                                    decoding="async"
                                    class="h-10 w-10 rounded-full object-cover shadow-sm group-hover:shadow-md transition">
                            @endif
                        @endif
                        <span
                            class="font-display font-bold text-xl text-gray-900 tracking-tight group-hover:text-indigo-600 transition hidden sm:inline">
                            {{ $store->name }}
                        </span>
                    </a>
                </div>

                {{-- Derecha: Cuenta + Carrito (SIN BUSCADOR) --}}
                <div class="flex items-center gap-2">
                    {{-- Cuenta --}}
                    <a href="/login"
                        class="p-2 rounded-full text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="sr-only">Cuenta</span>
                    </a>

                    {{-- Carrito --}}
                    <button @click="showCart = true"
                        class="relative p-2 rounded-full text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span x-show="count > 0" x-transition
                            class="absolute -top-1 -right-1 h-5 w-5 flex items-center justify-center bg-indigo-600 text-white text-xs font-bold rounded-full shadow-sm"
                            x-text="count"></span>
                        <span class="sr-only">Carrito</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile Menu Drawer (código completo omitido por brevedad, igual que antes) --}}
    <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition
        class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" style="display: none;">
        <div x-show="mobileMenuOpen" x-transition
            class="absolute left-0 top-0 h-full w-80 bg-white shadow-xl overflow-y-auto">
            <div class="p-6">
                <button @click="mobileMenuOpen = false"
                    class="absolute top-4 right-4 p-2 text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <nav class="mt-8">
                    <ul class="space-y-4">
                        <li><a href="/"
                                class="block text-lg font-medium text-gray-900 hover:text-indigo-600 transition">Home</a>
                        </li>
                        <li><a href="/catalog"
                                class="block text-lg font-medium text-gray-900 hover:text-indigo-600 transition">Productos</a>
                        </li>
                        <li><a href="/categories"
                                class="block text-lg font-medium text-gray-900 hover:text-indigo-600 transition">Categorías</a>
                        </li>
                        @if($store->plan && $store->plan->code !== 'free' && $store->about && $store->about->is_published)
                            <li><a href="/about"
                                    class="block text-lg font-medium text-gray-900 hover:text-indigo-600 transition">Sobre
                                    Nosotros</a></li>
                        @endif
                        <li><a href="/contact"
                                class="block text-lg font-medium text-gray-900 hover:text-indigo-600 transition">Contacto</a>
                        </li>
                    </ul>
                </nav>

                @if(count($categories) > 0)
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Categorías</h3>
                        <ul class="space-y-3">
                            @foreach($categories as $category)
                                <li><a href="/catalog?category={{ $category->id }}"
                                        class="block text-base text-gray-700 hover:text-indigo-600 transition">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($store->hasSocials())
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Síguenos</h3>
                        <div class="flex gap-4">
                            @foreach($store->socialLinks() as $platform => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener"
                                    class="p-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
                                    <span class="sr-only">{{ ucfirst($platform) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-8 pt-8 border-t border-gray-200">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Español</span>
                        <span>{{ $store->currency }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- Spacer para el Fixed Header - ARREGLADO --}}
<div class="transition-all duration-300" :style="scrolled ? 'height: 4rem' : 'height: 6.5rem'"></div>