@extends('layouts.panel')

@section('title', 'Pedidos - ' . auth()->user()->store->name)

@section('content')
    <div class="space-y-6" x-data="orderIndexComponent()">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Pedidos</h1>
                <p class="text-gray-600 mt-1">Administra tus pedidos y ventas</p>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Pendientes
                                </dt>
                                <dd class="text-lg font-medium text-gray-900">
                                    {{ $stats['pending'] }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M8 11v6h8v-6M8 11H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Pedidos Hoy
                                </dt>
                                <dd class="text-lg font-medium text-gray-900">
                                    {{ $stats['today_count'] }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Ventas Hoy
                                </dt>
                                <dd class="text-lg font-medium text-gray-900">
                                    S/ {{ number_format($stats['today_revenue'], 2) }}
                                </dd>
                            </dl>
                        </div>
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
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                        <input type="text" id="search" x-model="filters.search" placeholder="Nombre, teléfono o #pedido..."
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Estado Pedido</label>
                        <select id="status" x-model="filters.status"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Todos</option>
                            <option value="pending">Pendiente</option>
                            <option value="processing">En Proceso</option>
                            <option value="shipped">Enviado</option>
                            <option value="delivered">Entregado</option>
                            <option value="cancelled">Cancelado</option>
                        </select>
                    </div>

                    <!-- Payment Status -->
                    <div>
                        <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">Estado Pago</label>
                        <select id="payment_status" x-model="filters.payment_status"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Todos</option>
                            <option value="pending">Pendiente</option>
                            <option value="paid">Pagado</option>
                            <option value="failed">Fallido</option>
                            <option value="refunded">Reembolsado</option>
                        </select>
                    </div>
                </form>

                <div class="mt-4 flex justify-between items-center">
                    <button @click="applyFilters()" :disabled="loading"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md disabled:opacity-50">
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

        <!-- Orders Table -->
        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pedido
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Fecha
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Cliente
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Estado
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pago
                            </th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Acciones</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">
                                    <a
                                        href="{{ route('panel.orders.show', $order) }}">{{ $order->getFormattedOrderNumber() }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->customer_phone }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                    {{ $order->currency }} {{ number_format($order->total, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($order->status->value === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->status->value === 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status->value === 'delivered') bg-green-100 text-green-800
                                            @elseif($order->status->value === 'cancelled') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($order->status->value) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($order->payment_status->value === 'paid') bg-green-100 text-green-800
                                            @elseif($order->payment_status->value === 'pending') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($order->payment_status->value) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('panel.orders.show', $order) }}"
                                        class="text-blue-600 hover:text-blue-900">Ver Detalles</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    <p class="text-lg font-medium mt-2">No se encontraron pedidos</p>
                                    <p class="text-sm">Intenta ajustar los filtros de búsqueda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Stacked List -->
            <div class="md:hidden">
                <ul class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <li class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <a href="{{ route('panel.orders.show', $order) }}"
                                        class="text-lg font-bold text-blue-600">{{ $order->getFormattedOrderNumber() }}</a>
                                    <div class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-bold text-gray-900">{{ $order->currency }}
                                        {{ number_format($order->total, 2) }}</div>
                                    <div class="flex flex-col items-end gap-1 mt-1">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if($order->status->value === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($order->status->value === 'processing') bg-blue-100 text-blue-800
                                                @elseif($order->status->value === 'delivered') bg-green-100 text-green-800
                                                @elseif($order->status->value === 'cancelled') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($order->status->value) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                                <span class="text-xs text-gray-500">
                                    Pago:
                                    <span class="font-medium
                                            @if($order->payment_status->value === 'paid') text-green-600
                                            @elseif($order->payment_status->value === 'pending') text-yellow-600
                                            @else text-red-600 @endif">
                                        {{ ucfirst($order->payment_status->value) }}
                                    </span>
                                </span>
                                <a href="{{ route('panel.orders.show', $order) }}"
                                    class="inline-flex items-center px-3 py-1.5 border border-blue-600 text-blue-600 text-xs font-bold uppercase tracking-widest rounded transition hover:bg-blue-600 hover:text-white">
                                    Ver Detalles
                                </a>
                            </div>
                        </li>
                    @empty
                        <li class="p-8 text-center text-gray-500">
                            <p class="text-lg font-medium">No hay pedidos</p>
                        </li>
                    @endforelse
                </ul>
            </div>

            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            function orderIndexComponent() {
                return {
                    loading: false,
                    filters: {
                        search: '{{ request("search") }}',
                        status: '{{ request("status") }}',
                        payment_status: '{{ request("payment_status") }}'
                    },

                    init() {
                        console.log('Order Index Alpine.js initialized');
                    },

                    applyFilters() {
                        this.loading = true;
                        const params = new URLSearchParams();

                        Object.keys(this.filters).forEach(key => {
                            if (this.filters[key]) {
                                params.append(key, this.filters[key]);
                            }
                        });

                        const url = new URL(window.location.href);
                        url.search = params.toString();
                        window.location.href = url.toString();
                    },

                    resetFilters() {
                        this.filters = {
                            search: '',
                            status: '',
                            payment_status: ''
                        };
                        window.location.href = '{{ route("panel.orders.index") }}';
                    }
                }
            }
        </script>
    @endpush
@endsection