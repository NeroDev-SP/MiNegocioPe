<style>
    #sidebar {
        background: linear-gradient(180deg, #032F68 0%, #0B1C33 100%) !important;
    }

    .rub-sidebar-link {
        transition: all 0.2s ease-in-out;
        color: rgba(255, 255, 255, 0.7);
    }

    .rub-sidebar-link:hover {
        background-color: rgba(16, 185, 129, 0.2) !important;
        color: #ffffff !important;
    }

    .rub-sidebar-link.active {
        background-color: #10B981 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
</style>

{{-- Mobile Overlay Backdrop --}}
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity opacity-0"></div>

<aside id="sidebar" style="background: linear-gradient(180deg, #032F68 0%, #0B1C33 100%) !important;"
    class="fixed inset-y-0 left-0 z-50 w-64 text-white transition-transform transform -translate-x-full md:translate-x-0 md:static md:inset-0 flex flex-col min-h-screen shadow-2xl">

    <!-- Perfil Header -->
    <div class="p-6 border-b border-white/10 flex items-center gap-4 relative">
        <div
            class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-white font-bold text-lg shadow-sm border border-white/10 shrink-0">
            {{ substr(auth()->user()->name, 0, 1) }}
        </div>
        <div class="overflow-hidden">
            <h2 class="text-white font-semibold text-sm truncate" title="{{ auth()->user()->name }}">
                {{ auth()->user()->name }}
            </h2>
            <p class="text-xs text-white/60 truncate">
                {{ auth()->user()->store?->name ?? 'Sin Tienda' }}
            </p>
        </div>

        {{-- Close Button Mobile --}}
        <button id="closeSidebarBtn" class="md:hidden absolute top-4 right-4 text-white/50 hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navegación Principal -->
    <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
        <x-sidebar-link :href="route('panel.dashboard')" :active="request()->routeIs('panel.dashboard')"
            icon="dashboard">
            Dashboard
        </x-sidebar-link>

        <x-sidebar-link :href="route('panel.orders.index')" :active="request()->routeIs('panel.orders.*')"
            icon="orders">
            Órdenes
        </x-sidebar-link>

        <x-sidebar-link :href="route('panel.products.index')" :active="request()->routeIs('panel.products.*')"
            icon="products">
            Productos
        </x-sidebar-link>

        <x-sidebar-link :href="route('panel.categories.index')" :active="request()->routeIs('panel.categories.*')"
            icon="categories">
            Categorías
        </x-sidebar-link>

        @if(auth()->user()->store?->plan && auth()->user()->store?->plan->code !== 'free')
            <x-sidebar-link :href="route('panel.store.about')" :active="request()->routeIs('panel.store.about')"
                icon="store">
                Nosotros
            </x-sidebar-link>
        @endif
    </nav>

    <!-- Footer: Configuración & Logout -->
    <div class="p-4 border-t border-white/10 space-y-2">
        <x-sidebar-link :href="route('panel.settings.edit')" :active="request()->routeIs('panel.settings.*')"
            icon="settings">
            Configuraciones
        </x-sidebar-link>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors text-white/70 hover:text-white hover:bg-white/10 group">
                <svg class="w-5 h-5 transition-colors group-hover:text-red-300" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>

</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const openBtn = document.getElementById('sidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            const isClosed = sidebar.classList.contains('-translate-x-full');

            if (isClosed) {
                // Open
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10); // Fade in
            } else {
                // Close
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300); // Wait for transition
            }
        }

        if (openBtn) openBtn.addEventListener('click', toggleSidebar);
        if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
        if (overlay) overlay.addEventListener('click', toggleSidebar);
    });
</script>