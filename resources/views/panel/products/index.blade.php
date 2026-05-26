@extends('layouts.panel')

@section('title', 'Productos - ' . auth()->user()->store->name)

@section('content')
    <div class="space-y-6" x-data="productIndexComponent()">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Productos</h1>
                <p class="text-gray-600 mt-1">Gestiona tu catálogo de productos</p>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Plan Limits Display -->
                <div class="text-sm text-gray-600" x-show="planLimits.has_plan">
                    <span class="font-medium" x-text="planLimits.current_products"></span>
                    <span x-show="!planLimits.is_unlimited">/</span>
                    <span x-show="!planLimits.is_unlimited" x-text="planLimits.max_products"></span>
                    <span x-show="planLimits.is_unlimited">∞</span>
                    <span class="text-gray-500">productos</span>
                </div>

                <!-- Create Button -->
                <button id="create-product-btn" @click="createProduct()" :disabled="loading"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md disabled:opacity-50 transition-colors duration-200">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span x-show="!loading">Agregar Producto</span>
                    <span x-show="loading">Cargando...</span>
                </button>
            </div>
        </div>

        <!-- Plan Limit Warning -->
        <div x-show="showLimitWarning" class="rounded-lg bg-yellow-50 p-4 border border-yellow-200">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium text-yellow-800">
                        <span x-show="planLimits.percentage >= 100">Has alcanzado el límite de productos</span>
                        <span x-show="planLimits.percentage >= 90 && planLimits.percentage < 100">Cerca del límite de
                            productos</span>
                        <span x-show="planLimits.percentage >= 80 && planLimits.percentage < 90">Acercándote al límite de
                            productos</span>
                    </h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <span x-show="planLimits.percentage >= 100">
                            Has usado todos los productos de tu plan <strong x-text="planLimits.plan_name"></strong>.
                            <a href="{{ route('panel.billing.index') }}"
                                class="font-medium underline hover:text-yellow-600">Actualiza tu plan</a> para agregar más
                            productos.
                        </span>
                        <span x-show="planLimits.percentage >= 80 && planLimits.percentage < 100">
                            Has usado <strong x-text="planLimits.percentage + '%'"></strong> de tu límite de productos.
                            Te quedan <strong x-text="planLimits.remaining"></strong> productos.
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow rounded-lg border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Filtros</h2>
            </div>
            <div class="p-6">
                <form @submit.prevent="applyFilters()" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                        <input type="text" id="search" x-model="filters.search" placeholder="Nombre, descripción o SKU..."
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                        <select id="category" x-model="filters.category"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Todas las categorías</option>
                            @foreach($categories as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                        <select id="status" x-model="filters.status"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Todos</option>
                            <option value="active">Activo</option>
                            <option value="inactive">Inactivo</option>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Ordenar por</label>
                        <select id="sort" x-model="filters.sort"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="created_at:desc">Más reciente</option>
                            <option value="created_at:asc">Más antiguo</option>
                            <option value="name:asc">Nombre A-Z</option>
                            <option value="name:desc">Nombre Z-A</option>
                            <option value="price:asc">Precio menor</option>
                            <option value="price:desc">Precio mayor</option>
                        </select>
                    </div>
                </form>

                <div class="mt-4 flex justify-between items-center">
                    <button @click="applyFilters()" :disabled="loading"
                        class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-md disabled:opacity-50">
                        <svg class="h-4 w-4 mr-2" :class="{ 'animate-spin': loading }" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span x-text="loading ? 'Buscando...' : 'Aplicar Filtros'"></span>
                    </button>

                    <button @click="resetFilters()" class="text-gray-600 hover:text-gray-900 text-sm font-medium">
                        Limpiar filtros
                    </button>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div x-show="!loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $product)
                <div
                    class="bg-white shadow rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <!-- Product Image -->
                    <div class="w-full h-60 bg-white border-b border-gray-100 overflow-hidden flex items-center justify-center">
                        @if($product->images->count() > 0)
                            <img src="{{ Storage::url($product->images->first()->path) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-contain p-2 hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gray-50 flex items-center justify-center">
                                <div class="text-center">
                                    <img src="{{ auth()->user()->store->getProductPlaceholderUrl() }}" alt="Sin imagen"
                                        class="mx-auto h-20 w-20 opacity-40 grayscale">
                                    <p class="mt-2 text-xs text-gray-400">Sin imagen</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-medium text-gray-900 truncate pr-2">{{ $product->name }}</h3>
                            <span
                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                        {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>

                        <p class="text-gray-600 text-sm line-clamp-2 mb-2">
                            {{ Str::limit($product->description, 100) }}
                        </p>

                        <div class="flex justify-between items-center mb-3">
                            <div class="text-lg font-bold text-gray-900">
                                S/ {{ number_format($product->price, 2) }}
                            </div>
                            <div class="text-sm text-gray-500">
                                SKU: {{ $product->sku }}
                            </div>
                        </div>

                        <!-- Categories -->
                        @if($product->categories->count() > 0)
                            <div class="mb-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($product->categories->take(2) as $category)
                                        <span class="inline-flex px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                    @if($product->categories->count() > 2)
                                        <span class="inline-flex px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                            +{{ $product->categories->count() - 2 }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex justify-between items-center">
                            <div class="flex space-x-2">
                                <a href="{{ route('panel.products.show', $product) }}"
                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Ver
                                </a>
                                <a href="{{ route('panel.products.edit', $product) }}"
                                    class="text-green-600 hover:text-green-800 text-sm font-medium">
                                    Editar
                                </a>
                            </div>

                            <button @click="deleteProduct({{ $product->id }}, '{{ $product->name }}')"
                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No hay productos</h3>
                        <p class="mt-1 text-sm text-gray-500">Comienza agregando tu primer producto.</p>
                        <div class="mt-6">
                            <button @click="createProduct()"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50">
                                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Agregar Producto
                            </button>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="text-center py-12">
            <svg class="animate-spin h-8 w-8 text-blue-600 mx-auto" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <p class="mt-2 text-sm text-gray-600">Cargando productos...</p>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="bg-white px-4 py-3 border border-gray-200 rounded-lg">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            function productIndexComponent() {
                return {
                    // Estado del componente
                    loading: false,

                    // Límites del plan
                    planLimits: @json($planLimits),

                    // Filtros
                    filters: {
                        search: '{{ request("search") }}',
                        category: '{{ request("category") }}',
                        status: '{{ request("status") }}',
                        sort: '{{ request("sort", "created_at:desc") }}'
                    },

                    // Inicialización
                    init() {
                        console.log('Product Index Alpine.js initialized');
                        console.log('Plan limits:', this.planLimits);

                        // Configurar tour guiado si es necesario
                        this.initTour();
                    },

                    // Propiedades computadas
                    get showLimitWarning() {
                        return this.planLimits.has_plan &&
                            !this.planLimits.is_unlimited &&
                            this.planLimits.percentage >= 80;
                    },

                    // Crear nuevo producto
                    createProduct() {
                        // Check removed to force allow
                        window.location.href = '{{ route("panel.products.create") }}';
                    },

                    // Aplicar filtros
                    applyFilters() {
                        this.loading = true;

                        const params = new URLSearchParams();

                        Object.keys(this.filters).forEach(key => {
                            if (this.filters[key]) {
                                if (key === 'sort') {
                                    const [sortBy, order] = this.filters[key].split(':');
                                    params.append('sort', sortBy);
                                    params.append('order', order);
                                } else {
                                    params.append(key, this.filters[key]);
                                }
                            }
                        });

                        const url = new URL(window.location.href);
                        url.search = params.toString();
                        window.location.href = url.toString();
                    },

                    // Resetear filtros
                    resetFilters() {
                        this.filters = {
                            search: '',
                            category: '',
                            status: '',
                            sort: 'created_at:desc'
                        };

                        // Redireccionar sin parámetros
                        window.location.href = '{{ route("panel.products.index") }}';
                    },

                    // Eliminar producto
                    async deleteProduct(productId, productName) {
                        if (!confirm(`¿Estás seguro de que quieres eliminar "${productName}"?`)) {
                            return;
                        }

                        this.loading = true;

                        try {
                            const response = await fetch(`/panel/products/${productId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            });

                            const data = await response.json();

                            if (data.success) {
                                // Recargar página para mostrar cambios
                                window.location.reload();
                            } else {
                                alert(data.error || 'Error al eliminar el producto');
                            }
                        } catch (error) {
                            console.error('Error deleting product:', error);
                            alert('Error al eliminar el producto');
                        } finally {
                            this.loading = false;
                        }
                    },

                    // Mostrar modal de upgrade
                    showUpgradeModal() {
                        if (confirm(`Has alcanzado el límite de ${this.planLimits.max_products} productos de tu plan ${this.planLimits.plan_name}.\n\n¿Quieres actualizar tu plan para agregar más productos?`)) {
                            window.location.href = '{{ route("panel.billing.index") }}';
                        }
                    },

                    // Inicializar tour guiado
                    initTour() {
                        // Verificar si driver.js está disponible
                        const driverLib = window.driver;

                        // Solo mostrar si es la primera vez y no hay productos
                        if (driverLib && {{ $products->count() === 0 ? 'true' : 'false' }}) {
                            const tourShown = localStorage.getItem('products_tour_shown');
                            if (!tourShown) {
                                setTimeout(() => {
                                    const driverInstance = driverLib({
                                        showProgress: true,
                                        nextBtnText: 'Siguiente',
                                        prevBtnText: 'Anterior',
                                        doneBtnText: 'Entendido',
                                        steps: [
                                            {
                                                element: '#create-product-btn',
                                                popover: {
                                                    title: '📦 Agrega tu primer producto',
                                                    description: 'Comienza agregando productos a tu catálogo. Puedes subir hasta 3 imágenes por producto.',
                                                    side: "bottom",
                                                    align: 'center'
                                                }
                                            }
                                        ]
                                    });

                                    driverInstance.drive();
                                    localStorage.setItem('products_tour_shown', 'true');
                                }, 1000);
                            }
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection