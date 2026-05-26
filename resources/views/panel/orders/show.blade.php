@extends('layouts.panel')

@section('title', 'Pedido ' . $order->getFormattedOrderNumber() . ' - ' . auth()->user()->store->name)

@section('content')
    <div class="space-y-6" x-data="orderDetailComponent()">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('panel.orders.index') }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Pedido {{ $order->getFormattedOrderNumber() }}</h1>
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Ticket Actions -->
                @if($ticketExists)
                    <a href="{{ route('ticket.download', ['order' => $order->id]) }}" target="_blank"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Ticket PDF
                    </a>
                @endif

                <!-- WhatsApp Actions -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.867-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                        </svg>
                        Contactar
                        <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-show="open"
                        class="origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-10"
                        style="display: none;">
                        <div class="py-1">
                            <button @click="generateWhatsAppLink('update')"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                📢 Actualización general
                            </button>
                            @if($order->payment_status->value === 'pending')
                                <button @click="generateWhatsAppLink('payment_reminder')"
                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    💰 Recordatorio de pago
                                </button>
                            @endif
                            @if($order->status->value === 'processing')
                                <button @click="generateWhatsAppLink('shipping')"
                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    🚚 Notificar envío
                                </button>
                            @endif
                            @if($order->status->value === 'delivered')
                                <button @click="generateWhatsAppLink('completed')"
                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    ✅ Agradecimiento
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Details (Left Column) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Items Table -->
                <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-900">Ítems del Pedido</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Producto</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Precio</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Cant.</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                @if($item->product && $item->product->images->count() > 0)
                                                    <img class="h-10 w-10 rounded-full object-cover"
                                                        src="{{ Storage::url($item->product->images->first()->path) }}"
                                                        alt="">
                                                @else
                                                    <div
                                                        class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                        <span class="text-xs text-gray-500">Sin foto</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $item->product_name }}</div>
                                                <div class="text-xs text-gray-500">SKU: {{ $item->product_sku }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">
                                        {{ $order->currency }} {{ number_format($item->price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                        {{ $order->currency }} {{ number_format($item->total, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">Subtotal</td>
                                <td class="px-6 py-3 text-right text-sm font-bold text-gray-900">{{ $order->currency }}
                                    {{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-sm font-medium text-gray-500">Impuestos
                                </td>
                                <td class="px-6 py-3 text-right text-sm font-bold text-gray-900">{{ $order->currency }}
                                    {{ number_format($order->tax, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-base font-medium text-gray-900">Total</td>
                                <td class="px-6 py-3 text-right text-base font-bold text-gray-900">{{ $order->currency }}
                                    {{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Customer Notes -->
                @if($order->notes)
                    <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-yellow-50">
                            <h3 class="text-lg font-medium text-yellow-800">Notas del Cliente</h3>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-700 whitespace-pre-line">{{ $order->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar: Status & Actions -->
            <div class="space-y-6">
                <!-- Order Status -->
                <div class="bg-white shadow rounded-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-900">Estado del Pedido</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Estado Actual</label>
                            <select x-model="status" @change="updateStatus()" :disabled="loading"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                <option value="pending">Pendiente</option>
                                <option value="processing">En Proceso</option>
                                <option value="shipped">Enviado</option>
                                <option value="delivered">Entregado</option>
                                <option value="cancelled">Cancelado</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Estado de Pago</label>
                            <select x-model="paymentStatus" @change="updatePaymentStatus()" :disabled="loading"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                <option value="pending">Pendiente</option>
                                <option value="paid">Pagado</option>
                                <option value="failed">Fallido</option>
                                <option value="refunded">Reembolsado</option>
                            </select>
                        </div>

                        <!-- Visual Indicators -->
                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-500">Estado:</span>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" :class="{
                                          'bg-yellow-100 text-yellow-800': status === 'pending',
                                          'bg-blue-100 text-blue-800': status === 'processing',
                                          'bg-indigo-100 text-indigo-800': status === 'shipped',
                                          'bg-green-100 text-green-800': status === 'delivered',
                                          'bg-red-100 text-red-800': status === 'cancelled'
                                      }" x-text="status.charAt(0).toUpperCase() + status.slice(1)">
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">Pago:</span>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" :class="{
                                          'bg-green-100 text-green-800': paymentStatus === 'paid',
                                          'bg-yellow-100 text-yellow-800': paymentStatus === 'pending',
                                          'bg-red-100 text-red-800': paymentStatus === 'failed' || paymentStatus === 'refunded'
                                      }" x-text="paymentStatus.charAt(0).toUpperCase() + paymentStatus.slice(1)">
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-white shadow rounded-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-900">Cliente</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase">Nombre</label>
                            <p class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase">Teléfono</label>
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-900">{{ $order->customer_phone }}</p>
                                <a href="tel:{{ $order->customer_phone }}" class="text-gray-400 hover:text-gray-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 12.284 3 6V5z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @if($order->customer_email)
                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase">Email</label>
                                <p class="text-sm font-medium text-gray-900">{{ $order->customer_email }}</p>
                            </div>
                        @endif
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase">Entrega</label>
                            <p class="text-sm text-gray-900">
                                @if(str_contains($order->billing_address, '[Delivery]'))
                                    🚚 Envío a domicilio
                                    <span
                                        class="block text-xs text-gray-500 mt-1">{{ str_replace('[Delivery]', '', $order->billing_address) }}</span>
                                @else
                                    🏪 Recojo en tienda
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function orderDetailComponent() {
                return {
                    // Estado
                    loading: false,
                    status: '{{ $order->status->value }}',
                    paymentStatus: '{{ $order->payment_status->value }}',

                    // Inicialización
                    init() {
                        console.log('Order Detail Alpine.js initialized');
                    },

                    // Actualizar estado del pedido
                    async updateStatus() {
                        this.loading = true;
                        try {
                            const response = await fetch(`/panel/orders/{{ $order->id }}/status`, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: JSON.stringify({ status: this.status })
                            });

                            const data = await response.json();

                            if (data.success) {
                                // Notificar éxito (toast o similar)
                                console.log('Status updated:', data.new_status);
                            } else {
                                alert('Error al actualizar el estado');
                                // Revertir cambio visual si falla
                                window.location.reload();
                            }
                        } catch (error) {
                            console.error('Error updating status:', error);
                            alert('Error de conexión');
                        } finally {
                            this.loading = false;
                        }
                    },

                    // Actualizar estado de pago
                    async updatePaymentStatus() {
                        this.loading = true;
                        try {
                            const response = await fetch(`/panel/orders/{{ $order->id }}/payment-status`, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: JSON.stringify({ payment_status: this.paymentStatus })
                            });

                            const data = await response.json();

                            if (data.success) {
                                console.log('Payment status updated:', data.new_status);
                            } else {
                                alert('Error al actualizar el pago');
                                window.location.reload();
                            }
                        } catch (error) {
                            console.error('Error updating payment:', error);
                            alert('Error de conexión');
                        } finally {
                            this.loading = false;
                        }
                    },

                    // Generar y abrir enlace de WhatsApp
                    async generateWhatsAppLink(type) {
                        try {
                            const response = await fetch(`/panel/orders/{{ $order->id }}/whatsapp?type=${type}`, {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            });

                            const data = await response.json();

                            if (data.success) {
                                window.open(data.url, '_blank');
                            }
                        } catch (error) {
                            console.error('Error generating WhatsApp link:', error);
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection