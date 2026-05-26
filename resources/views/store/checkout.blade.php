@extends('layouts.store')

@section('content')
    <div x-data="checkoutForm()" x-init="initCheckout()" class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">

        <form @submit.prevent="submitOrder" class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">

            {{-- Columna Izquierda: Datos del Cliente --}}
            <section class="lg:col-span-7">
                <div class="mb-8">
                    <h1 class="text-3xl font-display font-bold text-gray-900 tracking-tight">Finalizar Compra</h1>
                    <p class="mt-2 text-gray-500">Completa tus datos para procesar el pedido.</p>
                </div>

                {{-- Card de Contacto --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 font-display mb-6 flex items-center gap-2">
                        <span
                            class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 text-sm">1</span>
                        Información de Contacto
                    </h2>

                    <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-6">
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                            <input type="text" id="name" name="name" x-model="form.name" required
                                class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 transition ease-in-out duration-200">
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono / WhatsApp</label>
                            <input type="tel" id="phone" name="phone" x-model="form.phone" required
                                class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 transition ease-in-out duration-200">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Correo Electrónico <span
                                    class="text-gray-400 font-normal">(Opcional)</span></label>
                            <input type="email" id="email" name="email" x-model="form.email"
                                class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 transition ease-in-out duration-200">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="document_type" class="block text-sm font-medium text-gray-700">Documento (DNI/RUC)
                                <span class="text-gray-400 font-normal">(Opcional)</span></label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <select x-model="form.document_type"
                                    class="rounded-l-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 bg-gray-50">
                                    <option value="DNI">DNI</option>
                                    <option value="RUC">RUC</option>
                                </select>
                                <input type="text" x-model="form.document_number"
                                    class="flex-1 rounded-r-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 ml-[-1px]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card de Entrega --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 font-display mb-6 flex items-center gap-2">
                        <span
                            class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 text-sm">2</span>
                        Entrega
                    </h2>

                    {{-- Opciones de Entrega --}}
                    <div class="space-y-4 mb-6">
                        <label
                            class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none"
                            :class="form.delivery_type === 'delivery' ? 'border-indigo-600 ring-2 ring-indigo-600' : 'border-gray-300'">
                            <input type="radio" name="delivery_type" value="delivery" x-model="form.delivery_type"
                                class="sr-only">
                            <span class="flex flex-1">
                                <span class="flex flex-col">
                                    <span class="block text-sm font-medium text-gray-900">📦 Envío a Domicilio</span>
                                    <span class="mt-1 flex items-center text-sm text-gray-500">Te lo llevamos a tu
                                        dirección</span>
                                </span>
                            </span>
                            <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor"
                                :class="form.delivery_type === 'delivery' ? '' : 'invisible'">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                    clip-rule="evenodd" />
                            </svg>
                        </label>

                        <label
                            class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none"
                            :class="form.delivery_type === 'pickup' ? 'border-indigo-600 ring-2 ring-indigo-600' : 'border-gray-300'">
                            <input type="radio" name="delivery_type" value="pickup" x-model="form.delivery_type"
                                class="sr-only">
                            <span class="flex flex-1">
                                <span class="flex flex-col">
                                    <span class="block text-sm font-medium text-gray-900">🏪 Recojo en Tienda</span>
                                    <span class="mt-1 flex items-center text-sm text-gray-500">Pasas a recoger tu
                                        pedido</span>
                                </span>
                            </span>
                            <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor"
                                :class="form.delivery_type === 'pickup' ? '' : 'invisible'">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                    clip-rule="evenodd" />
                            </svg>
                        </label>
                    </div>

                    {{-- Campo condicional: Dirección de Envío --}}
                    <div x-show="form.delivery_type === 'delivery'" x-collapse>
                        <label for="delivery_address" class="block text-sm font-medium text-gray-700 mb-1">
                            Dirección de Envío
                            <span class="text-gray-400 font-normal">(Opcional)</span>
                        </label>
                        <textarea id="delivery_address" name="delivery_address" rows="3" x-model="form.delivery_details"
                            class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition ease-in-out duration-200"
                            placeholder="Ej: Av. Principal 123, Distrito, Referencia: Casa azul"></textarea>
                        <p class="mt-2 text-xs text-gray-500">
                            💡 Agregar tu dirección ayuda a agilizar tu pedido, pero es opcional.
                        </p>
                    </div>

                    {{-- Campo condicional: Fecha/Hora de Recojo --}}
                    <div x-show="form.delivery_type === 'pickup'" x-collapse>
                        <label for="pickup_time" class="block text-sm font-medium text-gray-700 mb-1">
                            ¿Cuándo pasarás a recoger?
                            <span class="text-gray-400 font-normal">(Opcional)</span>
                        </label>
                        <input type="text" id="pickup_time" name="pickup_time" x-model="form.delivery_details"
                            class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 transition ease-in-out duration-200"
                            placeholder="Ej: Mañana por la tarde, Hoy a las 5pm">
                        <p class="mt-2 text-xs text-gray-500">
                            💡 Indicar cuándo vendrás ayuda a tener tu pedido listo, pero es opcional.
                        </p>
                    </div>
                </div>


            </section>

            {{-- Columna Derecha: Resumen Sticky --}}
            <section class="lg:col-span-5 mt-10 lg:mt-0">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden lg:sticky lg:top-24">
                    <div class="p-6 sm:p-8 bg-gray-50 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900 font-display">Resumen del Pedido</h2>
                        <p class="text-sm text-gray-500 mt-1">Revisa tus productos</p>
                    </div>

                    <div class="px-6 py-6 sm:px-8 max-h-96 overflow-y-auto custom-scrollbar">
                        <ul role="list" class="divide-y divide-gray-100">
                            <template x-for="item in cart" :key="item.id">
                                <li class="flex py-4">
                                    <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                        <template x-if="item.image">
                                            <img :src="item.image" :alt="item.name"
                                                class="h-full w-full object-cover object-center">
                                        </template>
                                        <template x-if="!item.image">
                                            <div class="h-full w-full bg-gray-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-gray-300" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>

                                    <div class="ml-4 flex flex-1 flex-col">
                                        <div>
                                            <div class="flex justify-between text-base font-medium text-gray-900">
                                                <h3 x-text="item.name" class="font-display"></h3>
                                                <p class="ml-4">{{ $store->currency }} <span
                                                        x-text="(item.price * item.qty).toFixed(2)"></span></p>
                                            </div>
                                        </div>
                                        <div class="flex flex-1 items-end justify-between text-sm">
                                            <p class="text-gray-500">Cant: <span x-text="item.qty"></span></p>
                                        </div>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div class="border-t border-gray-100 p-6 sm:p-8 bg-gray-50">
                        <div class="flow-root">
                            <dl class="-my-4 text-sm divide-y divide-gray-200">
                                <div class="py-4 flex items-center justify-between">
                                    <dt class="text-gray-600">Subtotal</dt>
                                    <dd class="font-medium text-gray-900">{{ $store->currency }} <span
                                            x-text="subtotal"></span></dd>
                                </div>

                                @if($store->shouldChargeTax())
                                    <div class="py-4 flex items-center justify-between">
                                        <dt class="text-gray-600">IGV ({{ $store->getTaxRate() }}%)</dt>
                                        <dd class="font-medium text-gray-900">{{ $store->currency }} <span x-text="tax"></span>
                                        </dd>
                                    </div>
                                @else
                                    <div class="py-4">
                                        <p class="text-xs text-green-600 italic flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Compra exonerada de IGV
                                        </p>
                                    </div>
                                @endif

                                <div class="py-4 flex items-center justify-between border-t border-gray-200">
                                    <dt class="text-base font-bold text-gray-900">Total a Pagar</dt>
                                    <dd class="text-xl font-bold text-indigo-600 font-display">{{ $store->currency }} <span
                                            x-text="total"></span></dd>
                                </div>
                            </dl>
                        </div>

                        <div class="mt-8">
                            <!-- Loading Button Component -->
                            <x-loading-button loading="loading">
                                Confirmar Pedido
                            </x-loading-button>

                            <p class="mt-4 text-center text-xs text-gray-400">
                                <svg class="inline-block w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Tus datos están seguros y encriptados.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    </div>

    <script>
        function checkoutForm() {
            return {
                cart: [],
                loading: false,
                form: {
                    name: '',
                    phone: '',
                    email: '',
                    delivery_type: 'delivery', // Default to delivery
                    delivery_details: '',
                    document_type: 'DNI',
                    document_number: '',
                    items: []
                },

                initCheckout() {
                    const saved = localStorage.getItem('cart_{{ $store->slug }}');
                    if (saved) {
                        this.cart = JSON.parse(saved);
                        this.form.items = this.cart;
                    }

                    if (this.cart.length === 0) {
                        window.location.href = "/catalog";
                    }
                },

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0).toFixed(2);
                },

                get tax() {
                    @if($store->shouldChargeTax())
                        return (parseFloat(this.subtotal) * {{ $store->getTaxRate() / 100 }}).toFixed(2);
                    @else
                        return '0.00';
                    @endif
                            },

                get total() {
                    return (parseFloat(this.subtotal) + parseFloat(this.tax)).toFixed(2);
                },

                submitOrder() {
                    if (this.loading) return;
                    this.loading = true;

                    // Preparar payload con los nombres correctos que espera el backend
                    const payload = {
                        customer_name: this.form.name,
                        customer_phone: this.form.phone,
                        customer_email: this.form.email || '',
                        document_type: this.form.document_type,
                        document_number: this.form.document_number || '',
                        cart_data: JSON.stringify(this.cart), // El backend espera JSON string
                        delivery_type: this.form.delivery_type,
                        delivery_address: this.form.delivery_type === 'delivery' ? this.form.delivery_details : '',
                        pickup_time: this.form.delivery_type === 'pickup' ? this.form.delivery_details : '',
                        notes: ''
                    };

                    fetch("/checkout", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw response;
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                // Limpiar carrito
                                localStorage.removeItem('cart_{{ $store->slug }}');
                                // Redirigir a confirmación (o WhatsApp si es el flujo)
                                window.location.href = data.redirect_url || "/catalog";
                            } else {
                                alert('Error: ' + data.message);
                                this.loading = false;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            // Intentar leer el mensaje de error del response
                            if (error.json) {
                                error.json().then(errData => {
                                    let msg = errData.message || 'Ocurrió un error al procesar el pedido.';
                                    alert(msg);
                                }).catch(() => {
                                    alert('Ocurrió un error de red o servidor.');
                                });
                            } else {
                                alert('Error de conexión. Intente nuevamente.');
                            }
                            this.loading = false;
                        });
                }
            }
        }
    </script>
@endsection