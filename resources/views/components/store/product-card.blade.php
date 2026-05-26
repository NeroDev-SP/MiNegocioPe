@props(['product', 'store'])

<div
    class="group relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden border border-gray-100">
    <!-- Image Container -->
    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-100 xl:aspect-w-7 xl:aspect-h-8 relative">
        <a href="{{ route('store.product', [$store->slug, $product->id]) }}" class="block w-full h-full">
            @php
                // Safely get product images with null checks
                $images = $product->images ?? collect();
                $img1 = $images->get(0)?->path ?? null;
                $img2 = $images->get(1)?->path ?? null;
            @endphp

            @if($img1)
                <!-- Primary Image (Product Only) -->
                <img src="{{ asset('storage/' . $img1) }}" alt="{{ $product->name ?? 'Producto' }}" loading="lazy"
                    onerror="this.src='https://placehold.co/400x400?text=Imagen+No+Disponible'"
                    class="absolute inset-0 h-full w-full object-cover object-center transition-all duration-500 ease-in-out {{ $img2 ? 'group-hover:opacity-0 group-hover:scale-105' : 'group-hover:scale-105' }}">

                @if($img2)
                    <!-- Secondary Image (Model/Lifestyle - Hover State) -->
                    <img src="{{ asset('storage/' . $img2) }}" alt="{{ $product->name ?? 'Producto' }} - Vista alternativa"
                        loading="lazy" onerror="this.style.display='none'"
                        class="absolute inset-0 h-full w-full object-cover object-center opacity-0 scale-105 transition-all duration-500 ease-in-out group-hover:opacity-100 group-hover:scale-100">
                @endif
            @else
                <!-- Placeholder -->
                <div class="h-full w-full flex items-center justify-center bg-gray-50 text-gray-300">
                    <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif
        </a>

        <!-- Quick View Button -->
        <button @click.prevent="$dispatch('open-quick-view', {{ json_encode([
    'id' => $product->id,
    'name' => $product->name,
    'price' => (float) $product->price,
    'stock' => $product->stock,
    'notes' => $product->notes,
    'category' => $product->category ? ['name' => $product->category->name] : null,
    'images' => $product->images->map(fn($img) => ['path' => $img->path])->toArray()
]) }})" type="button" class="absolute top-4 right-4 z-10
                       bg-white hover:bg-gray-900 text-gray-900 hover:text-white
                       rounded-full p-3 shadow-lg
                       opacity-100 md:opacity-0 md:group-hover:opacity-100
                       transition-all duration-300
                       transform hover:scale-110 active:scale-95">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <span class="sr-only">Vista rápida</span>
        </button>

        <!-- Quick Add Button (Floating: Bottom aligned) -->
        <div
            class="absolute bottom-0 inset-x-0 p-4 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0 z-10">
            <button type="button" @click.prevent="add({{ json_encode([
    'id' => $product->id,
    'name' => $product->name,
    'price' => (float) $product->price,
    'image' => $img1 ? asset('storage/' . $img1) : ''
]) }})" class="w-full bg-gray-900 hover:bg-black text-white border border-transparent py-3 px-4 rounded-xl text-sm font-bold shadow-xl transition-all duration-200 flex items-center justify-center gap-2 transform active:scale-95">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Agregar
            </button>
        </div>
    </div>

    <!-- Product Info -->
    <div class="p-4 pt-3">
        <h3
            class="text-base sm:text-lg font-semibold text-gray-900 line-clamp-2 mb-1 group-hover:text-indigo-600 transition-colors">
            <a href="{{ route('store.product', [$store->slug, $product->id]) }}">
                <span aria-hidden="true" class="absolute inset-0 z-0"></span>
                {{ $product->name }}
            </a>
        </h3>

        <div class="flex items-end justify-between">
            <p class="text-sm text-gray-500 line-clamp-1 flex-1 mr-2 capitalize">
                {{ $product->category->name ?? '' }}
            </p>
            <p class="text-lg font-bold text-gray-900 font-display">
                {{ $store->currency }} {{ number_format($product->price, 2) }}
            </p>
        </div>
    </div>
</div>