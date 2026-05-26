<header class="bg-white shadow-sm px-4 py-3 flex items-center justify-between">

    <!-- Botón mobile -->
    <button id="sidebarBtn" class="md:hidden text-gray-700 text-xl">
        ☰
    </button>

    <div class="font-semibold text-gray-700">
        {{ auth()->user()->store->name ?? 'Mi Negocio' }}
    </div>

    <div class="flex items-center gap-4">
        <div class="text-sm text-gray-500 hidden md:block">
            Hola, {{ auth()->user()->name }} 👋
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex items-center gap-1 text-sm text-red-600 hover:text-red-800 font-medium transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25a2.25 2.25 0 00-2.25-2.25h-6.75a2.25 2.25 0 00-2.25 2.25v13.5a2.25 2.25 0 002.25 2.25h6.75a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                </svg>
                <span class="hidden md:inline">Salir</span>
            </button>
        </form>
    </div>

</header>