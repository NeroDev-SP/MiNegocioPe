@props(['store', 'categories'])

<!-- Mobile Sidebar Overlay & Drawer -->
<div x-data="{ 
    mobileOpen: false, 
    activeCategory: null,
    toggleCategory(id) {
        this.activeCategory = this.activeCategory === id ? null : id;
    }
}" @toggle-sidebar.window="mobileOpen = !mobileOpen" class="relative z-40 lg:hidden" role="dialog" aria-modal="true">

    <!-- Backdrop -->
    <div x-show="mobileOpen" x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black bg-opacity-25" @click="mobileOpen = false">
    </div>

    <!-- Drawer Panel -->
    <div x-show="mobileOpen" x-transition:enter="transition ease-in-out duration-300 transform"
        x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 z-40 bg-white w-full max-w-xs shadow-xl flex flex-col overflow-y-auto">

        <div class="px-4 py-6 flex items-center justify-between">
            <h2 class="text-lg font-bold font-display text-gray-900">Categorías</h2>
            <button type="button" @click="mobileOpen = false"
                class="-mr-2 w-10 h-10 bg-white p-2 rounded-md flex items-center justify-center text-gray-400 hover:bg-gray-50 focus:outline-none">
                <span class="sr-only">Cerrar menú</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            @foreach($categories as $category)
                <div class="border-b border-gray-100 last:border-0">
                    <button @click="toggleCategory({{ $category->id }})"
                        class="w-full flex items-center justify-between py-3 text-left group">
                        <div class="flex items-center gap-3">
                            <!-- Lordicon Placeholder (Free Folder Icon) -->
                            <div
                                class="w-8 h-8 flex items-center justify-center bg-gray-50 rounded-lg group-hover:bg-[color:var(--store-primary-fade)] transition-colors">
                                <lord-icon src="https://cdn.lordicon.com/fkaukecx.json" trigger="morph"
                                    :colors="activeCategory === {{ $category->id }} ? 'primary:var(--store-primary-color)' : 'primary:#9ca3af'"
                                    style="width:20px;height:20px">
                                </lord-icon>
                            </div>
                            <span
                                class="font-medium text-gray-700 group-hover:text-[color:var(--store-primary-color)] transition-colors"
                                :class="{ 'text-[color:var(--store-primary-color)] font-semibold': activeCategory === {{ $category->id }} }">
                                {{ $category->name }}
                            </span>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                            :class="{ 'rotate-180': activeCategory === {{ $category->id }} }" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Subcategories -->
                    <div x-show="activeCategory === {{ $category->id }}" x-collapse class="pl-12 pb-3 space-y-1">
                        <a href="/catalog?category={{ $category->id }}"
                            class="block py-1.5 text-sm text-gray-500 hover:text-[color:var(--store-primary-color)] hover:bg-gray-50 rounded-md px-2 -ml-2 transition-colors">
                            Ver Todo
                        </a>
                        {{-- Placeholder subcategories if relation exists, otherwise just generic --}}
                        @if($category->children && $category->children->count() > 0)
                            @foreach($category->children as $child)
                                <a href="/catalog?category={{ $child->id }}"
                                    class="block py-1.5 text-sm text-gray-500 hover:text-[color:var(--store-primary-color)] hover:bg-gray-50 rounded-md px-2 -ml-2 transition-colors">
                                    {{ $child->name }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach
        </nav>
    </div>
</div>

<!-- Desktop Sidebar (Fixed) -->
<aside
    class="hidden lg:flex lg:flex-col w-72 fixed inset-y-0 pt-20 pb-4 overflow-y-auto bg-white border-r border-gray-100 z-30"
    x-data="{ activeCategory: null }">

    <div class="px-6 mb-6">
        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Explorar</h3>
    </div>

    <nav class="flex-1 px-4 space-y-1">
        @if($categories->count() > 0)
            @foreach($categories as $category)
                <div x-data="{ expanded: false }">
                    <button @click="expanded = !expanded" @mouseenter="$el.querySelector('lord-icon').player.play()"
                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl group transition-all duration-200 hover:bg-[color:var(--store-primary-fade)]"
                        :class="{ 'bg-[color:var(--store-primary-fade)]': expanded }">
                        <div class="flex items-center gap-3">
                            <lord-icon src="https://cdn.lordicon.com/epietrgn.json" trigger="hover"
                                colors="primary:var(--store-primary-color)" style="width:24px;height:24px">
                            </lord-icon>
                            <span class="text-sm font-medium text-gray-600 group-hover:text-[color:var(--store-primary-color)]"
                                :class="{ 'text-[color:var(--store-primary-color)] font-semibold': expanded }">
                                {{ $category->name }}
                            </span>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-[color:var(--store-primary-color)] transition-transform duration-200"
                            :class="{ 'rotate-180': expanded }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="expanded" x-collapse class="mt-1 pl-11 pr-2 space-y-1 mb-2">
                        <a href="/catalog?category={{ $category->id }}"
                            class="block px-3 py-2 text-sm text-gray-500 rounded-lg hover:bg-gray-50 hover:text-[color:var(--store-primary-color)] transition-colors">
                            Ver Todo
                        </a>
                        {{-- Subcategories --}}
                        @if($category->children && $category->children->count() > 0)
                            @foreach($category->children as $child)
                                <a href="/catalog?category={{ $child->id }}"
                                    class="block px-3 py-2 text-sm text-gray-500 rounded-lg hover:bg-gray-50 hover:text-[color:var(--store-primary-color)] transition-colors">
                                    {{ $child->name }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="px-4 py-8 text-center bg-gray-50 rounded-lg mx-4">
                <p class="text-sm text-gray-500 font-medium">Sin categorías</p>
                <p class="text-xs text-gray-400 mt-1">Agrega productos activos.</p>
            </div>
        @endif
    </nav>

    <!-- Footer of Sidebar removed as requested -->
</aside>