@extends('layouts.store')

@section('content')
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        {{-- Header con Breadcrumb --}}
        <div class="mb-10 text-center sm:text-left">
            <h1 class="text-4xl font-display font-bold text-gray-900 tracking-tight mb-2">
                Tu Carrito
            </h1>
            <p class="text-gray-500">
                Revisa tus productos antes de finalizar la compra.
            </p>
        </div>

        <div x-show="count > 0" class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start anim-fade-in-up">

            {{-- Lista de Productos --}}
            <section class="lg:col-span-7">
                <ul role="list"
                    class="divide-y divide-gray-100 bg-white/80 backdrop-blur-md rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <template x-for="item in items" :key="item.id">
                        <li class="p-6 sm:p-8 flex transition duration-300 hover:bg-white/50">
                            <!-- Imagen -->
                            <div
                                class="flex-shrink-0 h-24 w-24 sm:h-32 sm:w-32 rounded-xl border border-gray-100 overflow-hidden bg-gray-50">
                                <template x-if="item.image">
                                    <img :src="item.image" :alt="item.name"
                                        class="w-full h-full object-center object-cover transition duration-500 hover:scale-105">
                                </template>
                                <template x-if="!item.image">
                                    <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-300">
                                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </template>
                            </div>

                            <!-- Info -->
                            <div class="ml-6 flex-1 flex flex-col sm:flex-row sm:justify-between">
                                <div class="flex flex-col justify-between">
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900 font-display">
                                            <a :href="'/store/{{ $store->slug }}/product/' + item.slug" x-text="item.name"
                                                class="hover:text-indigo-600 transition"></a>
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">Unidad</p>
                                    </div>
                                    <div class="mt-4 sm:mt-0">
                                        <p class="text-lg font-bold text-indigo-600 font-display">
                                            {{ $store->currency }} <span x-text="(item.price * item.qty).toFixed(2)"></span>
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4 sm:mt-0 sm:ml-6 flex flex-col justify-between items-end">
                                    <!-- Controles cantidad -->
                                    <div class="flex items-center border border-gray-200 rounded-full">
                                        <button @click="updateQty(item.id, item.qty - 1)"
                                            class="p-2 rounded-l-full text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 12H4" />
                                            </svg>
                                        </button>
                                        <span class="px-4 py-1 text-sm font-semibold text-gray-900"
                                            x-text="item.qty"></span>
                                        <button @click="updateQty(item.id, item.qty + 1)"
                                            class="p-2 rounded-r-full text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </button>
                                    </div>

                                    <button @click="remove(item.id)" type="button"
                                        class="mt-4 text-sm font-medium text-red-500 hover:text-red-700 transition flex items-center gap-1 opacity-70 hover:opacity-100">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>
            </section>

            {{-- Resumen de Orden --}}
            <section class="lg:col-span-5 mt-16 lg:mt-0">
                <div
                    class="bg-white/90 backdrop-blur-md rounded-2xl shadow-lg border border-gray-100 px-6 py-8 sm:px-8 lg:sticky lg:top-24">
                    <h2 class="text-xl font-bold text-gray-900 font-display mb-6">Resumen del Pedido</h2>

                    <div class="flow-root">
                        <dl class="-my-4 text-sm divide-y divide-gray-100">
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-gray-600">Subtotal</dt>
                                <dd class="font-medium text-gray-900">{{ $store->currency }} <span x-text="total"></span>
                                </dd>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-gray-600">Envío</dt>
                                <dd class="font-medium text-green-600">Por calcular</dd>
                            </div>
                            <div class="py-4 flex items-center justify-between border-t border-gray-200">
                                <dt class="text-base font-bold text-gray-900">Total Estimado</dt>
                                <dd class="text-xl font-bold text-indigo-600 font-display">{{ $store->currency }} <span
                                        x-text="total"></span></dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('store.checkout', $store->slug) }}"
                            class="w-full bg-indigo-600 border border-transparent rounded-xl shadow-lg shadow-indigo-200 py-4 px-4 flex items-center justify-center text-base font-bold text-white hover:bg-indigo-700 hover:shadow-indigo-300 transform hover:-translate-y-0.5 transition-all duration-200">
                            Proceder al Pago
                            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="mt-6 text-center">
                        <a href="{{ route('store.home', $store->slug) }}"
                            class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Continuar Comprando
                        </a>
                    </div>

                    {{-- Trust Badges --}}
                    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-center gap-4 opacity-60 grayscale filter">
                        {{-- Iconos SVG de tarjetas (simulados) --}}
                        <div
                            class="h-6 w-10 flex items-center justify-center bg-gray-100 rounded text-xs font-bold text-gray-400">
                            VISA</div>
                        <div
                            class="h-6 w-10 flex items-center justify-center bg-gray-100 rounded text-xs font-bold text-gray-400">
                            MC</div>
                        <div
                            class="h-6 w-10 flex items-center justify-center bg-gray-100 rounded text-xs font-bold text-gray-400">
                            YAPE</div>
                    </div>
                </div>
            </section>
        </div>

        {{-- Empty State --}}
        <div x-show="count === 0" class="text-center py-24" style="display: none;">
            <div
                class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-indigo-50 mb-6 animate-bounce-slow">
                <svg class="h-10 w-10 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold font-display text-gray-900 mb-2">Tu carrito está vacío</h2>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto">Parece que aún no has encontrado lo que buscas. ¡Explora nuestra
                colección!</p>
            <a href="{{ route('store.home', $store->slug) }}"
                class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all duration-200 hover:-translate-y-1">
                Ir a la Tienda
            </a>
        </div>
    </div>
@endsection