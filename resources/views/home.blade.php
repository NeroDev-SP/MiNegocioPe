@extends('layouts.marketing')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-indigo-50 via-white to-purple-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Hero Content -->
                <div class="space-y-8">
                    <div class="inline-block">
                        <span class="bg-indigo-100 text-indigo-600 text-sm font-semibold px-4 py-2 rounded-full">
                            🚀 Lanza tu tienda en minutos
                        </span>
                    </div>

                    <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                        Tu negocio en línea
                        <span class="text-indigo-600">sin complicaciones</span>
                    </h1>

                    <p class="text-xl text-gray-600 leading-relaxed">
                        MiNegocio.pe es la plataforma integral para gestionar ventas, inventario y sobre todo llevar tu
                        tienda al siguiente nivel.
                        Potencia tu emprendimiento con herramientas profesionales.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center px-8 py-4 bg-indigo-600 text-white text-lg font-semibold rounded-xl hover:bg-indigo-700 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                            Crear mi Tienda Gratis
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a href="#features"
                            class="inline-flex items-center justify-center px-8 py-4 bg-white text-gray-700 text-lg font-semibold rounded-xl hover:bg-gray-50 transition-all border-2 border-gray-200">
                            Ver Demo
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="flex items-center gap-8 pt-8 border-t border-gray-200">
                        <div>
                            <p class="text-3xl font-bold text-gray-900">500+</p>
                            <p class="text-sm text-gray-600">Tiendas activas</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-900">10K+</p>
                            <p class="text-sm text-gray-600">Ventas procesadas</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-900">98%</p>
                            <p class="text-sm text-gray-600">Satisfacción</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative lg:h-[600px]">
                    <div
                        class="absolute inset-0 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-3xl transform rotate-3 opacity-10">
                    </div>
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1632&q=80"
                        alt="Dashboard de ventas"
                        class="relative rounded-3xl shadow-2xl object-cover w-full h-full border-4 border-white">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-base text-indigo-600 font-semibold tracking-wide uppercase mb-4">Características</h2>
                <p class="text-4xl font-bold text-gray-900 mb-4">
                    Todo lo que necesitas para vender
                </p>
                <p class="text-xl text-gray-600">
                    Centraliza tus operaciones y cumple con las normativas locales sin esfuerzo técnico.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="relative p-8 bg-white rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:shadow-xl transition-all group">
                    <div
                        class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors">
                        <svg class="w-7 h-7 text-indigo-600 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Tienda Online Propia</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Despliega tu catálogo en minutos con un subdominio personalizado y carrito de compras integrado.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="relative p-8 bg-white rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:shadow-xl transition-all group">
                    <div
                        class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-purple-600 transition-colors">
                        <svg class="w-7 h-7 text-purple-600 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Facturación Electrónica</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Emisión de comprobantes (Boletas y Facturas) conectados directamente con SUNAT/OSE.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="relative p-8 bg-white rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:shadow-xl transition-all group">
                    <div
                        class="w-14 h-14 bg-pink-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-pink-600 transition-colors">
                        <svg class="w-7 h-7 text-pink-600 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Gestión de Inventario</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Controla tu stock en tiempo real, recibe alertas de productos por agotarse y más.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div
                    class="relative p-8 bg-white rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:shadow-xl transition-all group">
                    <div
                        class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-600 transition-colors">
                        <svg class="w-7 h-7 text-green-600 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pedidos en Línea</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Recibe pedidos 24/7, gestiona estados y notifica a tus clientes automáticamente.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div
                    class="relative p-8 bg-white rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:shadow-xl transition-all group">
                    <div
                        class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-yellow-600 transition-colors">
                        <svg class="w-7 h-7 text-yellow-600 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Reportes y Analytics</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Toma decisiones inteligentes con dashboards y reportes detallados de tu negocio.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div
                    class="relative p-8 bg-white rounded-2xl border-2 border-gray-100 hover:border-indigo-200 hover:shadow-xl transition-all group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors">
                        <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">100% Responsive</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Tu tienda se ve perfecta en cualquier dispositivo: móvil, tablet o desktop.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-br from-indigo-600 to-purple-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-6">
                ¿Listo para hacer crecer tu negocio?
            </h2>
            <p class="text-xl text-indigo-100 mb-8">
                Únete a cientos de emprendedores que ya están vendiendo en línea con MiNegocio.pe
            </p>
            <a href="{{ route('register') }}"
                class="inline-flex items-center px-8 py-4 bg-white text-indigo-600 text-lg font-semibold rounded-xl hover:bg-gray-50 transition-all transform hover:scale-105 shadow-xl">
                Crear mi Tienda Gratis
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
            <p class="text-indigo-200 text-sm mt-4">
                ✓ Sin tarjeta de crédito &nbsp; • &nbsp; ✓ 30 días de prueba gratis &nbsp; • &nbsp; ✓ Cancela cuando quieras
            </p>
        </div>
    </section>
@endsection