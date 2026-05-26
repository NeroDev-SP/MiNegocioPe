@props(['store'])

<div x-show="showCart" x-effect="window.dispatchEvent(new CustomEvent('cart-toggle', { detail: { isOpen: showCart } }))"
    style="display: none;" class="relative z-50" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
    <!-- Overlay -->
    <div x-show="showCart" x-transition:enter="ease-in-out duration-500" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-500"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" @click="showCart = false"></div>

    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <!-- Drawer Panel -->
                <div x-show="showCart"
                    x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="pointer-events-auto w-screen max-w-md">

                    <div class="flex h-full flex-col bg-white shadow-xl">
                        <!-- Drawer Header -->
                        <div class="flex items-start justify-between px-4 py-6 sm:px-6 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900 font-display" id="slide-over-title">Tu Carrito
                            </h2>
                            <div class="ml-3 flex h-7 items-center">
                                <button type="button" class="relative -m-2 p-2 text-gray-400 hover:text-gray-500"
                                    @click="showCart = false">
                                    <span class="absolute -inset-0.5"></span>
                                    <span class="sr-only">Cerrar panel</span>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Item List -->
                        <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                            <div class="flow-root">
                                <ul role="list" class="-my-6 divide-y divide-gray-100">
                                    <template x-for="item in items" :key="item.id">
                                        <li class="flex py-6">
                                            <!-- Image -->
                                            <div
                                                class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-xl border border-gray-100 bg-gray-50">
                                                <template x-if="item.image">
                                                    <img :src="item.image" :alt="item.name"
                                                        class="h-full w-full object-cover object-center">
                                                </template>
                                                <template x-if="!item.image">
                                                    <div
                                                        class="h-full w-full flex items-center justify-center text-gray-300">
                                                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1"
                                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                    </div>
                                                </template>
                                            </div>

                                            <div class="ml-4 flex flex-1 flex-col">
                                                <div>
                                                    <div
                                                        class="flex justify-between text-base font-medium text-gray-900">
                                                        <h3 class="font-display">
                                                            <a href="#" x-text="item.name"></a>
                                                        </h3>
                                                        <p class="ml-4 whitespace-nowrap">{{ $store->currency }} <span
                                                                x-text="(item.price * item.qty).toFixed(2)"></span></p>
                                                    </div>
                                                    <!-- Optional: Variant/Size if available -->
                                                    <!-- <p class="mt-1 text-sm text-gray-500">Talla: M</p> -->
                                                </div>
                                                <div class="flex flex-1 items-end justify-between text-sm">
                                                    <!-- Quantity Controls Mini -->
                                                    <div class="flex items-center border border-gray-200 rounded-lg">
                                                        <button
                                                            @click="if(item.qty > 1) { item.qty--; } else { remove(item.id); }"
                                                            class="px-2 py-1 text-gray-500 hover:text-indigo-600">-</button>
                                                        <span class="px-2 text-gray-900 font-medium"
                                                            x-text="item.qty"></span>
                                                        <button @click="item.qty++"
                                                            class="px-2 py-1 text-gray-500 hover:text-indigo-600">+</button>
                                                    </div>

                                                    <div class="flex">
                                                        <button type="button" @click="remove(item.id)"
                                                            class="font-medium text-red-500 hover:text-red-600 text-xs uppercase tracking-wide">Eliminar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </template>

                                    <!-- Empty State -->
                                    <li x-show="items.length === 0" class="py-12 text-center" style="display: none;">
                                        <div class="flex flex-col items-center justify-center">
                                            <div
                                                class="h-20 w-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                                <svg class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                                </svg>
                                            </div>
                                            <p class="text-gray-500 text-lg">Tu carrito está vacío</p>
                                            <button @click="showCart = false"
                                                class="mt-4 text-indigo-600 font-medium hover:text-indigo-500">Seguir
                                                comprando</button>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div x-show="items.length > 0" class="border-t border-gray-100 px-4 py-6 sm:px-6 bg-gray-50">
                            <div class="flex justify-between text-base font-medium text-gray-900 mb-4">
                                <p>Subtotal</p>
                                <p>{{ $store->currency }} <span
                                        x-text="items.reduce((sum, item) => sum + (item.price * item.qty), 0).toFixed(2)"></span>
                                </p>
                            </div>
                            <!-- <p class="mt-0.5 text-sm text-gray-500 mb-6">El envío e impuestos se calculan en el checkout.</p> -->
                            <div class="grid grid-cols-2 gap-4">
                                <a href="/cart"
                                    class="flex items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50">Ver
                                    Carrito</a>
                                <a href="/checkout"
                                    class="flex items-center justify-center rounded-xl border border-transparent bg-gray-900 px-6 py-3 text-base font-bold text-white shadow-sm hover:bg-black">Hacer
                                    Pedido</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>