@extends('layouts.panel')

@section('title', 'Crear Producto - ' . auth()->user()->store->name)

@section('content')
    <div class="max-w-4xl mx-auto space-y-6" x-data="productCreateComponent({ csrfToken: '{{ csrf_token() }}' })">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-bold text-gray-900">Crear Producto</h1>
                    <button type="button" @click="startTour()" class="text-blue-600 hover:text-blue-800"
                        title="Ver guía de ayuda">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                        </svg>
                    </button>
                </div>
                <p class="text-gray-600 mt-1">Agrega un nuevo producto a tu catálogo</p>
            </div>
            <div class="text-sm text-gray-600" x-show="planLimits.has_plan">
                <span class="font-medium" x-text="planLimits.current_products"></span>
                <span x-show="!planLimits.is_unlimited">/</span>
                <span x-show="!planLimits.is_unlimited" x-text="planLimits.max_products"></span>
                <span x-show="planLimits.is_unlimited">∞</span>
                <span class="text-gray-500">productos</span>
            </div>
        </div>

        <!-- Plan Limit Warning -->
        <div x-show="showLimitWarning" class="rounded-lg bg-red-50 p-4 border border-red-200">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Has alcanzado el límite de productos</h3>
                    <div class="mt-2 text-sm text-red-700">
                        Has usado todos los productos de tu plan <strong x-text="planLimits.plan_name"></strong>.
                        <a href="{{ route('panel.billing.index') }}"
                            class="font-medium underline hover:text-red-600">Actualiza tu plan</a> para crear más productos.
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <form @submit.prevent="submitForm()" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white shadow rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-medium text-gray-900">Información Básica</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Product Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nombre del Producto <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" x-model="form.name" required maxlength="255"
                                    placeholder="Ej: Polo básico negro"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    :class="{ 'border-red-300': errors.name }">
                                <div x-show="errors.name" class="mt-1 text-sm text-red-600" x-text="errors.name"></div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                    Descripción <span class="text-red-500">*</span>
                                </label>
                                <textarea id="description" x-model="form.description" required rows="4" maxlength="2000"
                                    placeholder="Describe tu producto detalladamente..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    :class="{ 'border-red-300': errors.description }"></textarea>
                                <div class="mt-1 flex justify-between text-sm">
                                    <div x-show="errors.description" class="text-red-600" x-text="errors.description"></div>
                                    <div class="text-gray-500">
                                        <span x-text="form.description.length"></span>/2000 caracteres
                                    </div>
                                </div>
                            </div>

                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">
                                    Precio (S/) <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">S/</span>
                                    </div>
                                    <input type="number" id="price" x-model="form.price" required min="0" max="999999.99"
                                        step="0.01" placeholder="0.00"
                                        class="w-full pl-10 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        :class="{ 'border-red-300': errors.price }">
                                </div>
                                <p class="mt-1 text-xs text-gray-600">
                                    💡 <strong>Importante:</strong> El precio ingresado NO incluye IGV.
                                    El impuesto se sumará automáticamente al checkout si aplica.
                                </p>
                                <div x-show="errors.price" class="mt-1 text-sm text-red-600" x-text="errors.price"></div>
                            </div>

                            <!-- Stock -->
                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">
                                    Stock Disponible <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="stock" x-model="form.stock" required min="0" max="999999" step="1"
                                    placeholder="0"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    :class="{ 'border-red-300': errors.stock }">
                                <p class="mt-1 text-xs text-gray-500">Cantidad de unidades disponibles para venta</p>
                                <div x-show="errors.stock" class="mt-1 text-sm text-red-600" x-text="errors.stock"></div>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                                    Notas Adicionales
                                    <span class="text-gray-500 font-normal">(Disponibilidad, tallas, colores, etc.)</span>
                                </label>
                                <textarea id="notes" x-model="form.notes" rows="3" maxlength="1000"
                                    placeholder="Ej: Disponible en tallas S, M, L. Colores: negro, blanco, azul."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    :class="{ 'border-red-300': errors.notes }"></textarea>
                                <div class="mt-1 flex justify-between text-sm">
                                    <div x-show="errors.notes" class="text-red-600" x-text="errors.notes"></div>
                                    <div class="text-gray-500">
                                        <span x-text="form.notes ? form.notes.length : 0"></span>/1000 caracteres
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Images Upload -->
                    <div class="bg-white shadow rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-medium text-gray-900">Imágenes del Producto</h2>
                            <p class="text-sm text-gray-600 mt-1">Máximo 3 imágenes. JPG, PNG, GIF hasta 2MB cada una.</p>
                        </div>
                        <div class="p-6">
                            <!-- Upload Area -->
                            <div @dragover.prevent="dragover = true" @dragleave.prevent="dragover = false"
                                @drop.prevent="handleDrop($event)" :class="{ 'border-blue-500 bg-blue-50': dragover }"
                                class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center transition-colors duration-200">

                                <input type="file" id="images" multiple accept="image/*" @change="handleImageUpload($event)"
                                    class="hidden">

                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>

                                <div class="mt-4">
                                    <label for="images" class="cursor-pointer">
                                        <span class="text-base font-medium text-blue-600 hover:text-blue-500">Selecciona
                                            archivos</span>
                                        <span class="text-gray-600"> o arrastra aquí</span>
                                    </label>
                                </div>

                                <p class="text-sm text-gray-500 mt-2">PNG, JPG, GIF hasta 2MB</p>
                            </div>

                            <!-- Image Previews -->
                            <div x-show="selectedImages.length > 0" class="mt-6">
                                <h3 class="text-sm font-medium text-gray-900 mb-3">Imágenes seleccionadas:</h3>
                                <div class="grid grid-cols-3 gap-4">
                                    <template x-for="(image, index) in selectedImages" :key="index">
                                        <div class="relative group">
                                            <img :src="image.preview" :alt="'Imagen ' + (index + 1)"
                                                class="w-full h-32 object-cover rounded-lg border border-gray-200">
                                            <button type="button" @click="removeImage(index)"
                                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                            <div
                                                class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                                <span x-text="index === 0 ? 'Principal' : 'Imagen ' + (index + 1)"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <div x-show="errors.images" class="mt-2 text-sm text-red-600" x-text="errors.images"></div>
                            </div>

                            <!-- No Image Placeholder -->
                            <div x-show="selectedImages.length === 0" class="mt-6 p-4 bg-gray-50 rounded-lg">
                                <div class="text-center">
                                    <img :src="defaultPlaceholder" alt="Imagen por defecto"
                                        class="mx-auto h-24 w-24 opacity-50 mb-2">
                                    <p class="text-sm text-gray-600">
                                        Sin imágenes. Se usará la imagen por defecto de tu rubro de negocio.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Product Settings -->
                    <div class="bg-white shadow rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-medium text-gray-900">Configuración</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Categories -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Categorías</label>
                                <div class="space-y-2 max-h-32 overflow-y-auto">
                                    @forelse($categories as $id => $name)
                                        <label class="flex items-center">
                                            <input type="checkbox" :value="{{ $id }}" x-model="form.categories"
                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <span class="ml-2 text-sm text-gray-700">{{ $name }}</span>
                                        </label>
                                    @empty
                                        <p class="text-sm text-gray-500">
                                            No hay categorías.
                                            <a href="{{ route('panel.categories.create') }}"
                                                class="text-blue-600 hover:text-blue-500">Crear una</a>
                                        </p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Product Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Producto</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="is_digital" :value="false" x-model="form.is_digital"
                                            class="border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Producto físico</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="is_digital" :value="true" x-model="form.is_digital"
                                            class="border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">Producto digital</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" x-model="form.is_active"
                                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Producto activo</span>
                                </label>
                                <p class="mt-1 text-xs text-gray-500">Los productos inactivos no aparecen en tu tienda</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white shadow rounded-lg border border-gray-200">
                        <div class="p-6">
                            <div class="space-y-3">
                                <button type="submit" :disabled="!canSubmit || submitting"
                                    class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                                    <svg x-show="submitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none"
                                        viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <span x-text="submitting ? 'Creando producto...' : 'Crear Producto'"></span>
                                </button>

                                <a href="{{ route('panel.products.index') }}"
                                    class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 font-medium rounded-md transition-colors duration-200">
                                    Cancelar
                                </a>
                            </div>

                            <!-- Save as Draft (future feature) -->
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <button type="button" @click="saveAsDraft()"
                                    class="w-full text-sm text-gray-600 hover:text-gray-900">
                                    💾 Guardar borrador
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function productCreateComponent(config) {
                return {
                    // Estado del formulario
                    form: {
                        name: '',
                        description: '',
                        price: '',
                        stock: 0,
                        notes: '',
                        categories: [],
                        is_digital: false,
                        is_active: true
                    },

                    // Config
                    csrfToken: config.csrfToken,

                    // Estado de la interfaz
                    submitting: false,
                    dragover: false,
                    selectedImages: [],
                    errors: {},

                    // Límites del plan
                    planLimits: @json($planLimits),

                    // Placeholder por defecto
                    defaultPlaceholder: '{{ auth()->user()->store->getProductPlaceholderUrl() }}',

                    // Inicialización
                    init() {
                        console.log('Product Create Alpine.js initialized');
                        console.log('Plan limits:', this.planLimits);

                        // Configurar tour guiado
                        this.initTour();
                    },

                    // ... (resto de métodos getters y handlers iguales) ...

                    get showLimitWarning() {
                        return !this.planLimits.can_create;
                    },

                    get canSubmit() {
                        return this.form.name.trim() &&
                            this.form.description.trim() &&
                            this.form.price &&
                            parseFloat(this.form.price) >= 0 &&
                            this.form.stock !== '' &&
                            parseInt(this.form.stock) >= 0 &&
                            this.planLimits.can_create &&
                            !this.submitting;
                    },

                    handleImageUpload(event) {
                        this.processFiles(event.target.files);
                    },

                    handleDrop(event) {
                        this.dragover = false;
                        this.processFiles(event.dataTransfer.files);
                    },

                    processFiles(files) {
                        const maxFiles = 3 - this.selectedImages.length;
                        const validFiles = Array.from(files).slice(0, maxFiles);

                        validFiles.forEach(file => {
                            if (!file.type.startsWith('image/')) {
                                this.errors.images = 'Solo se permiten archivos de imagen';
                                return;
                            }
                            if (file.size > 2 * 1024 * 1024) {
                                this.errors.images = 'Las imágenes no pueden ser mayores a 2MB';
                                return;
                            }
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                this.selectedImages.push({
                                    file: file,
                                    preview: e.target.result,
                                    name: file.name
                                });
                            };
                            reader.readAsDataURL(file);
                        });

                        if (validFiles.length > 0) delete this.errors.images;
                        if (files.length > maxFiles) {
                            this.errors.images = `Solo puedes subir ${maxFiles} imágenes más`;
                            setTimeout(() => delete this.errors.images, 3000);
                        }
                    },

                    removeImage(index) {
                        this.selectedImages.splice(index, 1);
                        delete this.errors.images;
                    },

                    // Envío del formulario
                    async submitForm() {
                        if (!this.canSubmit) return;

                        this.submitting = true;
                        this.errors = {};

                        try {
                            const formData = new FormData();

                            // Datos del formulario
                            formData.append('name', this.form.name);
                            formData.append('description', this.form.description);
                            formData.append('price', this.form.price);
                            formData.append('stock', this.form.stock || 0);
                            formData.append('notes', this.form.notes || ''); // Asegurar string vacío
                            formData.append('is_digital', this.form.is_digital ? '1' : '0');
                            formData.append('is_active', this.form.is_active ? '1' : '0');

                            // Categorías
                            this.form.categories.forEach(categoryId => {
                                formData.append('categories[]', categoryId);
                            });

                            // Imágenes
                            this.selectedImages.forEach((image) => {
                                formData.append('images[]', image.file);
                            });

                            const response = await fetch('{{ route("panel.products.store") }}', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': this.csrfToken
                                }
                            });

                            const data = await response.json();

                            if (data.success) {
                                // Redireccionar al producto creado
                                window.location.href = data.redirect_url || '{{ route("panel.products.index") }}';
                            } else {
                                // Mostrar errores
                                this.errors = data.errors || {};

                                if (data.error) {
                                    alert(data.error);
                                }

                                if (data.upgrade_required) {
                                    this.showUpgradeModal();
                                }
                            }
                        } catch (error) {
                            console.error('Error creating product:', error);
                            alert('Error al crear el producto. Inténtalo de nuevo.');
                        } finally {
                            this.submitting = false;
                        }
                    },

                    // Guardar como borrador (placeholder)
                    saveAsDraft() {
                        localStorage.setItem('product_draft', JSON.stringify({
                            form: this.form,
                            timestamp: new Date().toISOString()
                        }));
                        alert('Borrador guardado localmente');
                    },

                    // Mostrar modal de upgrade
                    showUpgradeModal() {
                        if (confirm(`Has alcanzado el límite de productos de tu plan ${this.planLimits.plan_name}.\n\n¿Quieres actualizar tu plan?`)) {
                            window.location.href = '{{ route("panel.billing.index") }}';
                        }
                    },

                    // Iniciar tour manualmente
                    startTour() {
                        // Limpiar flag para forzar inicio
                        localStorage.removeItem('product_create_tour_shown');
                        this.initTour();
                    },

                    // Tour guiado
                    initTour() {
                        // Verificar si driver.js está disponible (window.driver)
                        // Verificar si driver.js está disponible
                        const driverLib = window.driver;

                        if (driverLib) {
                            const tourShown = localStorage.getItem('product_create_tour_shown');
                            if (!tourShown) {
                                setTimeout(() => {
                                    const driverInstance = driverLib({
                                        showProgress: true,
                                        nextBtnText: 'Siguiente',
                                        prevBtnText: 'Anterior',
                                        doneBtnText: 'Entendido',
                                        steps: [
                                            {
                                                element: '#name',
                                                popover: {
                                                    title: '📝 Nombre del producto',
                                                    description: 'Elige un nombre claro. Ej: "Zapatillas Urbanas Negras"',
                                                    side: "bottom",
                                                    align: 'start'
                                                }
                                            },
                                            {
                                                element: '[x-model="form.is_digital"]', // Selector del radio button o su contenedor
                                                popover: {
                                                    title: '📦 ¿Físico o Digital?',
                                                    description: '<b>Físico:</b> Productos tangibles que se envían (Ropa, Comida).<br><b>Digital:</b> Archivos o servicios online (E-books, Recargas).',
                                                    side: "left",
                                                    align: 'center'
                                                }
                                            },
                                            {
                                                element: '#price',
                                                popover: {
                                                    title: '💰 Precio',
                                                    description: 'Define el precio en Soles. Incluye IGV si aplica.',
                                                    side: "bottom",
                                                    align: 'start'
                                                }
                                            },
                                            {
                                                element: '#images',
                                                popover: {
                                                    title: '📷 Imágenes',
                                                    description: 'Sube fotos reales. Los clientes compran lo que ven.',
                                                    side: "top",
                                                    align: 'center'
                                                }
                                            }
                                        ]
                                    });

                                    driverInstance.drive();
                                    localStorage.setItem('product_create_tour_shown', 'true');
                                }, 1000);
                            }
                        } else {
                            console.warn('Driver.js no encontrado');
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection