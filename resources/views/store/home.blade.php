@extends('layouts.store')

@section('content')
    <!-- 1. Hero Section (Referencia: Mid-Season Sale) -->
    @if(optional($store->settings)->show_hero)
        <div class="relative bg-gray-900 h-[600px]">
            <!-- Background Image (Placeholder or Store Decoration) -->
            <div class="absolute inset-0 overflow-hidden">
                @if(optional($store->settings)->hero_image)
                    <img src="{{ Storage::url($store->settings->hero_image) }}" alt="Banner"
                        class="w-full h-full object-cover object-center opacity-60">
                @elseif($store->hero_image)
                    <img src="{{ asset('storage/' . $store->hero_image) }}" alt="Banner"
                        class="w-full h-full object-cover object-center opacity-60">
                @else
                    <img src="{{ asset('assets/templates/' . ($store->business_type ?? 'general') . '/hero.jpg') }}"
                        alt="Banner Placeholder" class="w-full h-full object-cover object-center opacity-60">
                @endif
                <div class="absolute inset-0 bg-gray-900 opacity-40"></div>
            </div>

            <div
                class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center items-center text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-white mb-6">
                    {{ optional($store->settings)->hero_title ?? $store->welcome_title ?? mb_strtoupper($store->name) }}
                </h1>
                <p class="mt-4 text-xl text-gray-200 max-w-2xl mx-auto mb-10">
                    {{ optional($store->settings)->hero_subtitle ?? $store->description ?? 'Descubre la nueva colección y encuentra tus favoritos.' }}
                </p>
                <a href="#productos"
                    class="inline-block bg-indigo-600 border border-transparent py-4 px-10 rounded-md font-bold text-white hover:bg-indigo-700 transition-colors duration-200 text-lg">
                    Ver Colección
                </a>
            </div>
        </div>
    @endif

    <!-- 2. Promotions / Featured (Optional replacement for Categories Grid) -->
    <!-- The Categories are now in the sidebar. We can use this space for banners or skip directly to products. -->

    <!-- 3. Trending Products (Referencia: Grid limpia) -->
    @if(optional($store->settings)->show_products)
        <div id="productos" class="bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="flex items-center justify-between mb-10">
                    <h2 class="text-3xl font-bold text-gray-900">Productos Destacados</h2>
                    <a href="/catalog" class="text-indigo-600 hover:text-indigo-500 font-medium flex items-center gap-1">
                        Ver todos <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <!-- Products Container: Carousel on Mobile, Grid on Desktop -->
                <div
                    class="flex overflow-x-auto gap-4 pb-4 snap-x snap-mandatory scrollbar-hide lg:grid lg:grid-cols-4 lg:gap-y-10 lg:gap-x-6 lg:xl:gap-x-8 lg:overflow-visible -mx-4 px-4 lg:mx-0 lg:px-0">
                    @foreach($products as $product)
                            @php
                                // Safely get product images with null checks
                                $images = $product->images ?? collect();
                                $img1 = $images->get(0)?->path ?? null;
                                $img2 = $images->get(1)?->path ?? null;
                            @endphp

                            <!-- Product Card (INTOCABLE - solo wrapper responsive) -->
                            <article
                                class="group relative flex-none w-[80%] sm:w-[45%] snap-start lg:w-auto lg:flex-auto bg-white rounded-xl shadow-sm overflow-hidden">
                                <!-- Image Container -->
                                <div class="relative w-full" style="padding-bottom: 100%;">
                                    <div class="absolute inset-0">
                                        @if($img1)
                                            <!-- Primary Image -->
                                            <img src="{{ asset('storage/' . $img1) }}" alt="{{ $product->name ?? 'Producto' }}"
                                                loading="lazy" onerror="this.src='https://placehold.co/400x400?text=Imagen+No+Disponible'"
                                                class="w-full h-full object-cover transition-all duration-500 ease-in-out {{ $img2 ? 'group-hover:opacity-0 group-hover:scale-105' : 'group-hover:scale-105' }}">

                                            @if($img2)
                                                <!-- Secondary Image (Hover) -->
                                                <img src="{{ asset('storage/' . $img2) }}"
                                                    alt="{{ $product->name ?? 'Producto' }} - Vista alternativa" loading="lazy"
                                                    onerror="this.style.display='none'"
                                                    class="absolute inset-0 w-full h-full object-cover opacity-0 scale-105 transition-all duration-500 ease-in-out group-hover:opacity-100 group-hover:scale-100">
                                            @endif
                                        @else
                                            <!-- Placeholder -->
                                            <img src="https://placehold.co/400x400?text=Sin+Imagen" alt="{{ $product->name ?? 'Producto' }}"
                                                class="w-full h-full object-cover">
                                        @endif
                                    </div>

                                    <!-- Quick View Button -->
                                    <button @click.prevent="$dispatch('open-quick-view', {{ json_encode([
                            'id' => $product->id,
                            'name' => $product->name,
                            'price' => (float) $product->price,
                            'stock' => $product->stock,
                            'notes' => $product->notes,
                            'category' => $product->category ? ['name' => $product->category->name] : null,
                            'images' => $product->images->map(fn($img) => ['path' => $img->path])->toArray()
                        ]) }})" type="button"
                                        class="absolute top-4 right-4 z-10 bg-white hover:bg-gray-900 text-gray-900 hover:text-white rounded-full p-3 shadow-lg opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-all duration-300 transform hover:scale-110 active:scale-95">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span class="sr-only">Vista rápida</span>
                                    </button>
                                </div>

                                <!-- Product Info -->
                                <div class="p-3">
                                    <h3 class="text-sm sm:text-base font-semibold text-gray-700 line-clamp-2 mb-1">
                                        <a href="/{{ $product->id }}">
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                    <p class="text-xs text-gray-500 mb-2">{{ $product->category->name ?? 'General' }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $store->currency }}
                                        {{ number_format($product->price, 2) }}</p>
                                </div>
                            </article>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    @endif

    <!-- 4. Perks Section (Referencia: 4 Iconos) -->
    <div class="bg-gray-50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 text-center">
                <!-- Perk 1 -->
                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 text-indigo-600 mb-6">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Devoluciones Fáciles</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Si no te encanta, devuélvelo. Proceso simple y sin
                        preguntas.</p>
                </div>
                <!-- Perk 2 -->
                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 text-indigo-600 mb-6">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Entrega Rápida</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Recibe tus productos en tiempo récord directamente en
                        tu puerta.</p>
                </div>
                <!-- Perk 3 -->
                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 text-indigo-600 mb-6">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Mejores Precios</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Calidad premium a precios justos. Ofertas todo el año.
                    </p>
                </div>
                <!-- Perk 4 -->
                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 text-indigo-600 mb-6">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Ayuda al Planeta</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Comprometidos con el medio ambiente y prácticas
                        sostenibles.</p>
                </div>
            </div>
        </div>
    </div>
@endsection