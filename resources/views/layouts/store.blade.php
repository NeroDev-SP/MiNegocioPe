<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $store->name ?? config('app.name', 'MiNegocioPe') }}</title>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js (Bundled in app.js or loaded here if needed, but we used vite) -->
    <!-- Fallback for Alpine if not in bundle yet, but ideally should be in app.js.
         For now keeping CDN for Alpine to ensure logic works until JS refactor, but strictly for logic -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Driver.js for guided tours -->
    <script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css">

    <!-- Lordicon (Free CDN) -->
    <script src="https://cdn.lordicon.com/lordicon.js"></script>

    <!-- Cart Helper -->
    <script>
        function storeCart() {
            return {
                items: [],
                showCart: false,

                initCart() {
                    const saved = localStorage.getItem('cart_{{ $store->slug }}');
                    this.items = saved ? JSON.parse(saved) : [];
                    this.$watch('items', (val) => {
                        localStorage.setItem('cart_{{ $store->slug }}', JSON.stringify(val));
                    });
                },

                add(product) {
                    const existing = this.items.find(i => i.id === product.id);
                    if (existing) {
                        existing.qty++;
                    } else {
                        const price = parseFloat(product.price);
                        this.items.push({
                            id: product.id,
                            name: product.name,
                            price: price,
                            image: product.image,
                            qty: 1
                        });
                    }
                    // Show feedback
                    const event = new CustomEvent('cart-updated', { detail: { message: 'Producto agregado' } });
                    window.dispatchEvent(event);
                },

                remove(id) {
                    this.items = this.items.filter(i => i.id !== id);
                    if (this.items.length === 0) {
                        localStorage.removeItem('cart_{{ $store->slug }}');
                    }
                },

                updateQty(id, qty) {
                    const item = this.items.find(i => i.id === id);
                    if (item) {
                        item.qty = parseInt(qty);
                        if (item.qty <= 0) this.remove(id);
                    }
                },

                clear() {
                    this.items = [];
                    localStorage.removeItem('cart_{{ $store->slug }}');
                },

                get count() {
                    return this.items.reduce((sum, item) => sum + item.qty, 0);
                },

                get total() {
                    return this.items.reduce((sum, item) => sum + (item.price * item.qty), 0).toFixed(2);
                }
            }
        }
    </script>
</head>

<body class="font-sans antialiased bg-slate-50 text-gray-900 h-full flex flex-col" x-data="storeCart()"
    x-init="initCart()">

    {{-- Header en 3 Capas --}}
    <x-store.store-header :store="$store" :categories="$categories ?? []" />

    <!-- Mini Cart Drawer -->
    <x-store.cart-drawer :store="$store" />

    <div class="flex flex-col lg:flex-row min-h-[calc(100vh-4rem)]">
        <!-- Sidebar Navigation -->
        <x-store.category-sidebar :store="$store" :categories="$categories ?? []" />

        <!-- Contenido Principal + Footer -->
        <div class="flex-grow w-full lg:pl-72 flex flex-col">
            <main class="flex-grow transition-all duration-300">
                @yield('content')
            </main>

            <!-- Footer Moderno -->
            @include('components.footer')
        </div>
    </div>

    <!-- Toast Notifications -->
    <div x-data="{ show: false, message: '' }"
        @cart-updated.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"
        class="fixed bottom-4 right-4 z-50">
        <div x-show="show" x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium text-gray-900" x-text="message"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Buttons Component -->
    <x-floating-buttons :store="$store" />

    <!-- Quick View Modal -->
    <x-store.quick-view-modal :store="$store" />

    <!-- Page-specific scripts -->
    @stack('scripts')
</body>

</html>