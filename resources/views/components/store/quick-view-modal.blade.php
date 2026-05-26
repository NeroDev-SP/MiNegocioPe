@props(['store'])

<!-- Quick View Modal Container -->
<div x-data="{
    open: false,
    product: null,
    quantity: 1,
    loading: false,
    currentImageIndex: 0,
    
    init() {
        // Listen for open-quick-view event
        this.$watch('open', value => {
            if (value) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
                this.quantity = 1;
                this.currentImageIndex = 0;
            }
        });
    },
    
    openModal(productData) {
        this.product = productData;
        this.open = true;
    },
    
    closeModal() {
        this.open = false;
        this.product = null;
    },
    
    addToCart() {
        if (!this.product) return;
        
        this.loading = true;
        
        // Use existing cart add function
        add({
            id: this.product.id,
            name: this.product.name,
            price: parseFloat(this.product.price),
            image: this.product.images && this.product.images.length > 0 
                ? '{{ asset('storage') }}/' + this.product.images[0].path 
                : ''
        });
        
        // Visual feedback
        setTimeout(() => {
            this.loading = false;
            this.closeModal();
        }, 500);
    },
    
    get currentImage() {
        if (!this.product || !this.product.images || this.product.images.length === 0) {
            return 'https://placehold.co/600x800?text=Sin+Imagen';
        }
        return '{{ asset('storage') }}/' + this.product.images[this.currentImageIndex].path;
    },
    
    get hasMultipleImages() {
        return this.product && this.product.images && this.product.images.length > 1;
    }
}" @open-quick-view.window="openModal($event.detail)" @keydown.escape.window="open && closeModal()"
    class="relative z-50">

    <!-- Backdrop -->
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="closeModal()"
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm" style="display: none;">
    </div>

    <!-- Modal -->
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 overflow-y-auto" style="display: none;">

        <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
            <!-- Modal Content -->
            <div @click.stop class="relative bg-white rounded-3xl shadow-2xl w-full max-w-5xl overflow-hidden">

                <!-- Close Button -->
                <button @click="closeModal()"
                    class="absolute top-4 right-4 z-20 bg-white hover:bg-gray-100 text-gray-600 hover:text-gray-900 rounded-full p-2 shadow-lg transition-all duration-200 transform hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">

                    <!-- Left: Image Gallery -->
                    <div class="bg-gray-50 p-6 lg:p-8">
                        <div class="space-y-4">
                            <!-- Main Image -->
                            <div class="aspect-w-3 aspect-h-4 bg-white rounded-2xl overflow-hidden shadow-sm">
                                <img :src="currentImage" :alt="product?.name || 'Producto'"
                                    class="w-full h-full object-cover object-center">
                            </div>

                            <!-- Thumbnail Gallery -->
                            <div x-show="hasMultipleImages" class="grid grid-cols-3 gap-3">
                                <template x-for="(image, index) in product?.images || []" :key="index">
                                    <button @click="currentImageIndex = index"
                                        :class="currentImageIndex === index ? 'ring-2 ring-indigo-600' : 'ring-1 ring-gray-200'"
                                        class="aspect-w-1 aspect-h-1 bg-white rounded-lg overflow-hidden shadow-sm hover:ring-2 hover:ring-indigo-400 transition-all">
                                        <img :src="'{{ asset('storage') }}/' + image.path"
                                            :alt="product?.name + ' - Imagen ' + (index + 1)"
                                            class="w-full h-full object-cover object-center">
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Product Info -->
                    <div class="p-6 lg:p-8 flex flex-col">
                        <!-- Product Name -->
                        <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2"
                            x-text="product?.name || 'Cargando...'"></h2>

                        <!-- Category -->
                        <p class="text-indigo-600 font-medium mb-4" x-show="product?.category"
                            x-text="product?.category?.name"></p>

                        <!-- Price -->
                        <div class="mb-6 pb-6 border-b border-gray-200">
                            <p class="text-3xl lg:text-4xl font-bold text-gray-900 font-display">
                                {{ $store->currency }} <span
                                    x-text="product?.price ? parseFloat(product.price).toFixed(2) : '0.00'"></span>
                            </p>
                        </div>

                        <!-- Description -->
                        <div class="mb-6 flex-1">
                            <p class="text-gray-600 leading-relaxed" x-show="product?.notes" x-text="product?.notes">
                            </p>
                            <p class="text-gray-400 italic" x-show="!product?.notes">Sin descripción disponible.</p>
                        </div>

                        <!-- Stock Status -->
                        <div class="mb-6">
                            <div x-show="product?.stock > 0"
                                class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-green-50 text-green-700 border border-green-200">
                                <span class="h-2 w-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                                <span>Disponible (<span x-text="product?.stock || 0"></span> unidades)</span>
                            </div>
                            <div x-show="product?.stock <= 0"
                                class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-red-50 text-red-700 border border-red-200">
                                <span class="h-2 w-2 rounded-full bg-red-500 mr-2"></span>
                                Agotado
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <button @click="addToCart()" :disabled="loading || (product?.stock <= 0)"
                            :class="loading ? 'bg-gray-400' : 'bg-indigo-600 hover:bg-indigo-700'"
                            class="w-full text-white font-bold py-4 px-6 rounded-xl shadow-lg transition-all duration-200 transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3">
                            <!-- Loading Spinner -->
                            <svg x-show="loading" class="animate-spin h-5 w-5 text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>

                            <!-- Cart Icon -->
                            <svg x-show="!loading" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>

                            <span x-text="loading ? 'Agregando...' : 'Agregar al Carrito'"></span>
                        </button>

                        <!-- Additional Info -->
                        <p class="mt-4 text-xs text-center text-gray-500">
                            Transacción protegida. Envíos coordinados por WhatsApp.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>