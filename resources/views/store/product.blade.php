@extends('layouts.store')

@section('content')
    <div class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <!-- Breadcrumb -->
            <nav class="flex mb-8 text-sm text-gray-500 font-medium">
                <a href="/catalog" class="hover:text-indigo-600 transition-colors">Inicio</a>
                <span class="mx-3 text-gray-300">/</span>
                <span class="text-gray-900 truncate">{{ $product->name }}</span>
            </nav>

            <div class="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16 items-start">

                <!-- Image Gallery (Modern Grid) -->
                <div class="product-gallery grid grid-cols-1 gap-4">
                    @if($product->images->count() > 0)
                        <!-- Primary Image (Large) -->
                        <div
                            class="aspect-w-3 aspect-h-4 bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                            <img src="{{ asset('storage/' . $product->images->first()->path) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover object-center cursor-pointer hover:scale-105 transition-transform duration-500">
                        </div>

                        <!-- Secondary Images (Grid) -->
                        @if($product->images->count() > 1)
                            <div class="grid grid-cols-2 gap-4">
                                @foreach($product->images->skip(1) as $image)
                                    <div
                                        class="aspect-w-3 aspect-h-4 bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover object-center cursor-pointer hover:scale-105 transition-transform duration-500">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div
                            class="aspect-w-3 aspect-h-4 bg-white rounded-2xl overflow-hidden flex items-center justify-center border border-gray-100 shadow-sm">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="mt-2 block text-sm font-medium text-gray-400">Sin imagen</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Product Info (Sticky Panel) -->
                <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0 lg:sticky lg:top-24">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                        <h1 class="text-3xl md:text-4xl font-display font-bold tracking-tight text-gray-900 mb-2">
                            {{ $product->name }}
                        </h1>

                        @if($product->category)
                            <p class="text-indigo-600 font-medium mb-6">{{ $product->category->name }}</p>
                        @endif

                        <div class="flex items-end gap-3 mb-8 pb-8 border-b border-gray-100">
                            <p class="text-4xl text-gray-900 font-bold font-display">
                                {{ $store->currency }} <span
                                    class="tracking-tight">{{ number_format($product->price, 2) }}</span>
                            </p>
                            <!-- Optional content for discount/old price would go here -->
                        </div>

                        <div class="prose prose-sm text-gray-500 mb-8 leading-relaxed">
                            @if($product->notes)
                                <p>{{ $product->notes }}</p>
                            @else
                                <p class="italic text-gray-400">Sin descripción detallada.</p>
                            @endif
                        </div>

                        <!-- Stock Status -->
                        <div class="mb-8">
                            @if($product->stock > 0)
                                <div
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-50 text-green-700 border border-green-100">
                                    <span class="h-2 w-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                                    Disponible ({{ $product->stock }} unidades)
                                </div>
                            @else
                                <div
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-50 text-red-700 border border-red-100">
                                    <span class="h-2 w-2 rounded-full bg-red-500 mr-2"></span>
                                    Agotado
                                </div>
                            @endif
                        </div>

                        <!-- Add to Cart Form -->
                        <div class="space-y-6" x-data="{ quantity: 1, adding: false }">
                            <button type="button" :disabled="adding || {{ $product->stock <= 0 ? 'true' : 'false' }}"
                                @click="adding = true; setTimeout(() => { add({{ json_encode([
        'id' => $product->id,
        'name' => $product->name,
        'price' => (float) $product->price,
        'image' => $product->images->first() ? asset('storage/' . $product->images->first()->path) : ''
    ]) }}); adding = false; }, 600)"
                                class="w-full bg-indigo-600 border border-transparent py-4 px-8 rounded-xl flex items-center justify-center text-lg font-bold text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-50 focus:ring-offset-0 transition-all shadow-lg hover:shadow-indigo-200 hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                                {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                <span x-show="!adding" class="flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    {{ $product->stock > 0 ? 'Agregar al Carrito' : 'Agotado' }}
                                </span>
                                <span x-show="adding" style="display: none;" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    Agregando...
                                </span>
                            </button>

                            <p class="text-xs text-center text-gray-500">
                                Transacción protegida. Envíos coordinados por WhatsApp.
                            </p>
                        </div>
                    </div>

                    <!-- Additional Info Accordion -->
                    <div class="mt-8 space-y-4" x-data="{ active: null }">
                        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                            <button @click="active = active === 1 ? null : 1"
                                class="w-full px-6 py-4 flex justify-between items-center text-left hover:bg-gray-50 transition-colors">
                                <span class="font-bold text-gray-900">Envíos y Entregas</span>
                                <svg class="w-5 h-5 text-gray-400 transform transition-transform"
                                    :class="{'rotate-180': active === 1}" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="active === 1" x-collapse>
                                <div class="px-6 pb-4 text-sm text-gray-500 leading-relaxed">
                                    Realizamos envíos a todo el Perú. Coordinamos el delivery exacto vía WhatsApp después de
                                    tu compra.
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                            <button @click="active = active === 2 ? null : 2"
                                class="w-full px-6 py-4 flex justify-between items-center text-left hover:bg-gray-50 transition-colors">
                                <span class="font-bold text-gray-900">Cambios y Devoluciones</span>
                                <svg class="w-5 h-5 text-gray-400 transform transition-transform"
                                    :class="{'rotate-180': active === 2}" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="active === 2" x-collapse>
                                <div class="px-6 pb-4 text-sm text-gray-500 leading-relaxed">
                                    Tienes 7 días para cambios por talla o falla de fábrica. El producto debe estar nuevo,
                                    con etiquetas y en su empaque original.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection