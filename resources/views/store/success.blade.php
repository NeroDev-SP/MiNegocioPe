@extends('layouts.store')

@section('title', 'Pedido Confirmado - ' . $store->name)

@section('content')
    <div class="min-h-screen bg-gray-50 py-8" x-data="checkoutSuccessComponent()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Success Header -->
            <div class="text-center mb-8">
                <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6">
                    <svg class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">¡Pedido Confirmado!</h1>
                <p class="text-xl text-gray-600">Tu pedido {{ $order->getFormattedOrderNumber() }} ha sido recibido
                    exitosamente</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Order Summary Card -->
                    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">Resumen del Pedido</h2>
                        </div>
                        <div class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900 mb-2">Información del Cliente</h3>
                                    <div class="text-sm text-gray-600 space-y-1">
                                        <p><span class="font-medium">Nombre:</span> {{ $order->customer_name }}</p>
                                        <p><span class="font-medium">Teléfono:</span> {{ $order->customer_phone }}</p>
                                        @if($order->customer_email)
                                            <p><span class="font-medium">Email:</span> {{ $order->customer_email }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900 mb-2">Entrega</h3>
                                    <div class="text-sm text-gray-600">
                                        @if(str_contains($order->billing_address, '[Delivery]'))
                                            <p class="flex items-center">
                                                <svg class="h-4 w-4 text-blue-500 mr-2" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2v0a2 2 0 01-2-2v-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                                                </svg>
                                                Envío a domicilio
                                            </p>
                                            <p class="mt-1">{{ str_replace('[Delivery]', '', $order->billing_address) }}</p>
                                        @else
                                            <p class="flex items-center">
                                                <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                                Recojo en tienda
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Ordered -->
                    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">Productos Solicitados</h2>
                        </div>
                        <div class="px-6 py-4">
                            <div class="space-y-4">
                                @foreach($order->items as $item)
                                    <div
                                        class="flex justify-between items-center py-3 border-b border-gray-100 last:border-b-0">
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900">{{ $item->product_name }}</h4>
                                            <p class="text-sm text-gray-600">SKU: {{ $item->product_sku }}</p>
                                            <p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium text-gray-900">
                                                S/ {{ number_format($item->subtotal + $item->tax_amount, 2) }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                S/ {{ number_format($item->unit_price, 2) }} c/u
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Totals -->
                            <div class="border-t border-gray-200 pt-4 mt-4">
                                <div class="space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Subtotal:</span>
                                        <span class="text-gray-900">S/ {{ number_format($order->subtotal, 2) }}</span>
                                    </div>
                                    @if($order->tax > 0)
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">IGV ({{ $order->tax_rate }}%):</span>
                                            <span class="text-gray-900">S/ {{ number_format($order->tax, 2) }}</span>
                                        </div>
                                    @endif
                                    <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-2">
                                        <span class="text-gray-900">Total:</span>
                                        <span class="text-gray-900">S/ {{ number_format($order->total, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Ticket Download Card -->
                    @if($ticketData)
                        <div class="bg-blue-50 rounded-lg border border-blue-200 p-6">
                            <div class="text-center">
                                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4">
                                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-blue-900 mb-2">📄 Tu Ticket de Pedido</h3>
                                <p class="text-sm text-blue-700 mb-4">
                                    Guarda este documento como respaldo de tu pedido
                                </p>

                                <a href="{{ $ticketData['download_url'] }}"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition-colors duration-200"
                                    id="download-ticket-btn" @click="downloadClicked()">
                                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Descargar Ticket PDF
                                </a>

                                <p class="text-xs text-blue-600 mt-2">
                                    <strong>⚠️ Importante:</strong> Este documento no es un comprobante de pago
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- WhatsApp Contact Card -->
                    <div class="bg-green-50 rounded-lg border border-green-200 p-6">
                        <div class="text-center">
                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                                <svg class="h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.867-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-green-900 mb-2">📱 Contactar por WhatsApp</h3>
                            <p class="text-sm text-green-700 mb-4">
                                Coordina el pago y entrega directamente con {{ $store->name }}
                            </p>

                            <a href="{{ $whatsappUrl }}" target="_blank"
                                class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-md transition-colors duration-200"
                                id="whatsapp-btn" @click="whatsappClicked()">
                                <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                                </svg>
                                Abrir WhatsApp
                            </a>

                            <p class="text-xs text-green-600 mt-2">
                                El mensaje ya está preparado con los detalles de tu pedido
                            </p>
                        </div>
                    </div>

                    <!-- Order Status Card -->
                    <div class="bg-yellow-50 rounded-lg border border-yellow-200 p-6">
                        <div class="text-center">
                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 mb-4">
                                <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-yellow-900 mb-2">⏳ Estado del Pedido</h3>
                            <div class="mb-4">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    {{ ucfirst($order->status->value) }}
                                </span>
                            </div>
                            <p class="text-sm text-yellow-700">
                                Tu pedido está pendiente de confirmación. El vendedor se contactará contigo pronto.
                            </p>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div class="bg-gray-50 rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">📋 Próximos Pasos</h3>
                        <div class="space-y-3 text-sm text-gray-600">
                            <div class="flex items-start">
                                <span
                                    class="flex-shrink-0 h-5 w-5 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3 mt-0.5">1</span>
                                <p>Descarga tu ticket como respaldo del pedido</p>
                            </div>
                            <div class="flex items-start">
                                <span
                                    class="flex-shrink-0 h-5 w-5 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3 mt-0.5">2</span>
                                <p>Contacta al vendedor por WhatsApp para coordinar el pago</p>
                            </div>
                            <div class="flex items-start">
                                <span
                                    class="flex-shrink-0 h-5 w-5 bg-purple-500 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3 mt-0.5">3</span>
                                <p>Realiza el pago y envía el comprobante</p>
                            </div>
                            <div class="flex items-start">
                                <span
                                    class="flex-shrink-0 h-5 w-5 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3 mt-0.5">4</span>
                                <p>Coordina la entrega o recojo de tu pedido</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back to Store -->
            <div class="text-center mt-8">
                <a href="/catalog"
                    class="inline-flex items-center px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-md transition-colors duration-200">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Volver a la Tienda
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function checkoutSuccessComponent() {
                return {
                    // Estado del componente
                    downloadStarted: false,
                    driver: null,

                    // Inicialización
                    init() {
                        console.log('Checkout Success Alpine.js initialized');

                        @if($ticketData)
                            // Iniciar descarga automática después de 2 segundos
                            setTimeout(() => {
                                this.triggerAutoDownload();
                            }, 2000);

                            // Marcar descarga como iniciada después de 3 segundos
                            setTimeout(() => {
                                this.downloadStarted = true;
                            }, 3000);

                            // Tour guiado con Driver.js
                            this.initTour();
                        @endif

                        // Configurar event listeners para beforeunload
                        this.setupUnloadProtection();
                    },

                    // Auto-descarga del ticket PDF
                    triggerAutoDownload() {
                        const downloadBtn = document.getElementById('download-ticket-btn');
                        if (downloadBtn) {
                            downloadBtn.click();
                            this.showDownloadMessage();
                        }
                    },

                    // Mostrar mensaje de descarga iniciada
                    showDownloadMessage() {
                        const ticketCard = document.querySelector('.bg-blue-50');
                        if (ticketCard) {
                            const message = document.createElement('div');
                            message.className = 'mt-3 p-2 bg-blue-100 text-blue-700 text-xs rounded';
                            message.innerHTML = '✅ Descarga iniciada automáticamente';
                            ticketCard.appendChild(message);

                            setTimeout(() => message.remove(), 5000);
                        }
                    },

                    // Manejar clic en descarga
                    downloadClicked() {
                        console.log('Ticket download clicked for order {{ $order->getFormattedOrderNumber() }}');

                        // Tracking opcional
                        if (typeof gtag !== 'undefined') {
                            gtag('event', 'ticket_download', {
                                'order_id': {{ $order->id }},
                                'store_slug': '{{ $store->slug }}'
                            });
                        }
                    },

                    // Manejar clic en WhatsApp
                    whatsappClicked() {
                        console.log('WhatsApp clicked for order {{ $order->getFormattedOrderNumber() }}');

                        // Tracking opcional
                        if (typeof gtag !== 'undefined') {
                            gtag('event', 'whatsapp_click', {
                                'order_id': {{ $order->id }},
                                'store_slug': '{{ $store->slug }}'
                            });
                        }
                    },

                    // Inicializar tour guiado con Driver.js
                    initTour() {
                        // Verificar si Driver.js está disponible
                        if (typeof driver !== 'undefined') {
                            this.driver = driver({
                                showProgress: true,
                                steps: [
                                    {
                                        element: '#download-ticket-btn',
                                        popover: {
                                            title: '📄 Tu Ticket de Pedido',
                                            description: 'Este es tu comprobante de pedido. Guárdalo como respaldo. La descarga ya se inició automáticamente.',
                                            side: "top",
                                            align: 'center'
                                        }
                                    },
                                    {
                                        element: '#whatsapp-btn',
                                        popover: {
                                            title: '📱 Contactar por WhatsApp',
                                            description: 'Usa este botón para contactar directamente con la tienda y coordinar el pago y entrega.',
                                            side: "top",
                                            align: 'center'
                                        }
                                    }
                                ]
                            });

                            // Iniciar tour después de 4 segundos (después de la descarga)
                            setTimeout(() => {
                                if (this.shouldShowTour()) {
                                    this.driver.drive();
                                }
                            }, 4000);
                        }
                    },

                    // Determinar si mostrar el tour
                    shouldShowTour() {
                        // Mostrar tour solo si es la primera vez
                        const tourShown = localStorage.getItem('checkout_tour_shown_{{ $store->slug }}');
                        if (!tourShown) {
                            localStorage.setItem('checkout_tour_shown_{{ $store->slug }}', 'true');
                            return true;
                        }
                        return false;
                    },

                    // Configurar protección contra cierre de página
                    setupUnloadProtection() {
                        @if($ticketData)
                            window.addEventListener('beforeunload', (e) => {
                                if (!this.downloadStarted) {
                                    const message = '¿Estás seguro? Tu ticket PDF se está descargando automáticamente.';
                                    e.returnValue = message;
                                    return message;
                                }
                            });
                        @endif
                        }
                }
            }
        </script>
    @endpush
@endsection