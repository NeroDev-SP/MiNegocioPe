{{-- Smart Floating Buttons: WhatsApp + Scroll to Top --}}
@props(['store'])

@php
    $isCheckoutPage = request()->routeIs('store.checkout.create') || request()->routeIs('store.checkout.success');
@endphp

<div x-data="{ 
        showScroll: false,
        isCartOpen: false,
        isCheckout: {{ $isCheckoutPage ? 'true' : 'false' }}
    }" @scroll.window="showScroll = (window.pageYOffset > 300)" @cart-toggle.window="isCartOpen = $event.detail.isOpen"
    class="fixed bottom-6 right-6 z-50 flex flex-col items-center gap-4">

    <!-- Scroll to Top Button -->
    <button x-show="showScroll && !isCartOpen" @click="window.scrollTo({top: 0, behavior: 'smooth'})"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
        class="p-3 bg-white text-gray-600 rounded-full shadow-xl border border-gray-100 hover:bg-indigo-50 hover:text-indigo-600 focus:outline-none transition-all transform hover:-translate-y-1"
        title="Volver arriba" style="display: none;">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    <!-- WhatsApp Button -->
    <div x-show="!isCartOpen && !isCheckout" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-75" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-75" style="display: none;">

        <a href="https://wa.me/51{{ $store->whatsapp ?? $store->phone }}" target="_blank" rel="noopener noreferrer"
            class="flex items-center justify-center w-14 h-14 md:w-16 md:h-16 rounded-full bg-green-500 hover:bg-green-600 shadow-lg hover:shadow-xl transition-all duration-300 animate-pulse-soft group"
            title="Contactar por WhatsApp">

            <!-- WhatsApp Icon -->
            <svg class="w-7 h-7 md:w-8 md:h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.867-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
            </svg>

            <!-- Tooltip on hover (desktop only) -->
            <span
                class="hidden md:block absolute bottom-full right-0 mb-2 px-3 py-1.5 bg-gray-900 text-white text-xs rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none">
                ¿Necesitas ayuda? Escríbenos
            </span>
        </a>
    </div>
</div>