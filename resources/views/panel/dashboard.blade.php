@extends('layouts.panel')

@section('title', 'Dashboard - ' . $store->name)

@section('content')
    <div class="space-y-6" x-data="dashboardComponent()">
        <!-- Header with Auto-refresh -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600">Bienvenido de vuelta, {{ auth()->user()->name }}</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-sm text-gray-500" x-text="`Actualizado: ${lastUpdated}`"></div>
                <button @click="refresh()" :disabled="loading"
                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                    :class="{ 'cursor-not-allowed': loading }">
                    <svg class="h-4 w-4 mr-1" :class="{ 'animate-spin': loading }" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span x-text="loading ? 'Actualizando...' : 'Actualizar'"></span>
                </button>
            </div>
        </div>

        <!-- Important Alerts -->
        @if(!empty($alerts))
            <div class="space-y-4">
                @foreach($alerts as $alert)
                    @php
                        $alertId = 'seller_alert_' . Str::slug($alert['title']) . '_' . md5($alert['message']);
                    @endphp
                    <div x-data="{ dismissed: localStorage.getItem('{{ $alertId }}') === 'true' }"
                         x-show="!dismissed"
                         x-transition
                        class="rounded-md p-4 relative @if($alert['type'] === 'warning') bg-yellow-50 border border-yellow-200 @elseif($alert['type'] === 'info') bg-blue-50 border border-blue-200 @else bg-green-50 border border-green-200 @endif">
                        
                        <!-- Botón para cerrar la alerta -->
                        <button @click="localStorage.setItem('{{ $alertId }}', 'true'); dismissed = true" 
                                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 focus:outline-none"
                                title="Ocultar esta alerta">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div class="flex pr-6">
                            <div class="flex-shrink-0">
                                @if($alert['type'] === 'warning')
                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                @elseif($alert['type'] === 'info')
                                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-3 flex-1">
                                <h3
                                    class="text-sm font-medium @if($alert['type'] === 'warning') text-yellow-800 @elseif($alert['type'] === 'info') text-blue-800 @else text-green-800 @endif">
                                    {{ $alert['title'] }}
                                </h3>
                                <div
                                    class="mt-2 text-sm @if($alert['type'] === 'warning') text-yellow-700 @elseif($alert['type'] === 'info') text-blue-700 @else text-green-700 @endif">
                                    {{ $alert['message'] }}
                                </div>
                                @if(isset($alert['action']))
                                    <div class="mt-3">
                                        <a href="{{ $alert['action']['url'] }}"
                                            class="text-sm font-medium @if($alert['type'] === 'warning') text-yellow-600 hover:text-yellow-500 @elseif($alert['type'] === 'info') text-blue-600 hover:text-blue-500 @else text-green-600 hover:text-green-500 @endif underline">
                                            {{ $alert['action']['text'] }} →
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="metrics-grid">
            <!-- Today's Orders -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M8 11v6h8v-6M8 11H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Pedidos Hoy
                                </dt>
                                <dd class="text-lg font-medium text-gray-900" x-text="metrics.today.orders">
                                    {{ $metrics['today']['orders'] }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <span class="font-medium text-gray-900"
                            x-text="metrics.today.pending_orders">{{ $metrics['today']['pending_orders'] }}</span>
                        <span class="text-gray-600"> pendientes</span>
                    </div>
                </div>
            </div>

            <!-- Today's Sales -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Ventas Hoy
                                </dt>
                                <dd class="text-lg font-medium text-gray-900"
                                    x-text="`${metrics.currency} ${parseFloat(metrics.today.sales).toFixed(2)}`">
                                    {{ $metrics['currency'] }} {{ number_format($metrics['today']['sales'], 2) }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <span class="font-medium text-gray-900"
                            x-text="metrics.today.delivered">{{ $metrics['today']['delivered'] }}</span>
                        <span class="text-gray-600"> entregados</span>
                    </div>
                </div>
            </div>

            <!-- Monthly Sales -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Ventas del Mes
                                </dt>
                                <dd class="text-lg font-medium text-gray-900"
                                    x-text="`${metrics.currency} ${parseFloat(metrics.month.sales).toFixed(2)}`">
                                    {{ $metrics['currency'] }} {{ number_format($metrics['month']['sales'], 2) }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        @if($metrics['month']['sales_growth'] > 0)
                            <span class="text-green-600 font-medium">+{{ $metrics['month']['sales_growth'] }}%</span>
                            <span class="text-gray-600"> vs mes anterior</span>
                        @elseif($metrics['month']['sales_growth'] < 0)
                            <span class="text-red-600 font-medium">{{ $metrics['month']['sales_growth'] }}%</span>
                            <span class="text-gray-600"> vs mes anterior</span>
                        @else
                            <span class="text-gray-600">Primer mes de ventas</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Plan Status -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-orange-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Plan Actual
                                </dt>
                                <dd class="text-lg font-medium text-gray-900">
                                    {{ $planLimits['plan_name'] ?? 'Sin Plan' }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        @if(isset($planLimits['status']['max_products']))
                            <span
                                class="font-medium text-gray-900">{{ $planLimits['status']['max_products']['current'] }}</span>
                            <span
                                class="text-gray-600">{{ $planLimits['status']['max_products']['limit'] === 'Ilimitado' ? '' : '/' . $planLimits['status']['max_products']['limit'] }}
                                productos</span>
                        @else
                            <span class="text-gray-600">Sin límites configurados</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Orders (Left Column - 2/3 width) -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-medium text-gray-900">Pedidos Recientes</h2>
                            <a href="{{ route('panel.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-500">
                                Ver todos →
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        @if($recentOrders->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Cliente
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Estado
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Fecha
                                        </th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="recent-orders-tbody">
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</div>
                                                <div class="text-sm text-gray-500">{{ $order->getFormattedOrderNumber() }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $metrics['currency'] }} {{ number_format($order->total, 2) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                                @if($order->status->value === 'pending') bg-yellow-100 text-yellow-800
                                                                @elseif($order->status->value === 'processing') bg-blue-100 text-blue-800
                                                                @elseif($order->status->value === 'delivered') bg-green-100 text-green-800
                                                                @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst($order->status->value) }}
                                                </span>
                                                @if($order->payment_status->value === 'paid')
                                                    <span
                                                        class="ml-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        Pagado
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $order->created_at->format('d/m H:i') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex items-center justify-end space-x-2">
                                                    <a href="{{ route('panel.orders.show', $order) }}"
                                                        class="text-blue-600 hover:text-blue-900" title="Ver detalles">
                                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </a>
                                                    @if($order->status->value !== 'pending')
                                                        <a href="{{ $order->whatsapp_url }}" target="_blank"
                                                            class="text-green-600 hover:text-green-900" title="Contactar por WhatsApp">
                                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path
                                                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                                                            </svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M8 11v6h8v-6M8 11H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No hay pedidos</h3>
                                <p class="mt-1 text-sm text-gray-500">Aún no tienes pedidos registrados.</p>
                                <div class="mt-6">
                                    <a href="{{ $store->public_url }}" target="_blank"
                                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Ver mi tienda
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                <!-- Top Products -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Productos Más Vendidos</h2>
                        <p class="text-sm text-gray-500">Este mes</p>
                    </div>
                    <div class="p-6">
                        @if(!empty($topProducts))
                            <div class="space-y-4">
                                @foreach($topProducts as $product)
                                    <div class="flex items-center">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $product->total_sold }} vendidos</p>
                                        </div>
                                        <div class="flex-shrink-0 text-sm font-medium text-gray-900">
                                            {{ $metrics['currency'] }} {{ number_format($product->total_revenue, 2) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-gray-500">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <p class="text-sm">No hay ventas este mes</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Plan Limits -->
                @if($planLimits['has_plan'])
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-medium text-gray-900">Uso del Plan</h2>
                            <p class="text-sm text-gray-500">{{ $planLimits['plan_name'] }}</p>
                        </div>
                        <div class="p-6 space-y-4">
                            @foreach($planLimits['status'] as $resource => $status)
                                <div>
                                    <div class="flex justify-between text-sm font-medium text-gray-900 mb-1">
                                        <span>{{ ucfirst(str_replace('max_', '', $resource)) }}</span>
                                        <span>{{ $status['current'] }}{{ $status['limit'] !== 'Ilimitado' ? '/' . $status['limit'] : '' }}</span>
                                    </div>
                                    @if($status['limit'] !== 'Ilimitado')
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="h-2 rounded-full @if($status['status'] === 'exceeded') bg-red-600 @elseif($status['status'] === 'warning') bg-yellow-500 @elseif($status['status'] === 'caution') bg-orange-500 @else bg-blue-600 @endif"
                                                style="width: {{ min($status['percentage'], 100) }}%"></div>
                                        </div>
                                    @else
                                        <div class="text-sm text-green-600">✓ Ilimitado</div>
                                    @endif
                                </div>
                            @endforeach

                            @if(!empty($planLimits['warnings']))
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    @foreach($planLimits['warnings'] as $warning)
                                        <p class="text-sm text-orange-600">⚠️ {{ $warning }}</p>
                                    @endforeach
                                    <div class="mt-2">
                                        <a href="{{ route('panel.billing.index') }}"
                                            class="text-sm text-blue-600 hover:text-blue-500">
                                            Ver planes →
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Quick Actions -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Acciones Rápidas</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <a href="{{ route('panel.products.create') }}"
                                class="w-full flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <svg class="mr-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Agregar Producto
                            </a>
                            <a href="{{ route('panel.orders.index') }}"
                                class="w-full flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <svg class="mr-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M8 11v6h8v-6M8 11H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2" />
                                </svg>
                                Ver Todos los Pedidos
                            </a>
                            <a href="{{ $store->public_url }}" target="_blank"
                                class="w-full flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <svg class="mr-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Ver Mi Tienda
                            </a>
                            <a href="{{ route('panel.settings.edit') }}"
                                class="w-full flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <svg class="mr-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Configuración
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardComponent() {
                return {
                    // Estado del componente
                    loading: false,
                    refreshTimeout: null,
                    lastUpdated: '{{ now()->format("H:i:s") }}',

                    // Métricas iniciales desde el servidor
                    metrics: {
                        today: {
                            orders: {{ $metrics['today']['orders'] }},
                            sales: {{ $metrics['today']['sales'] }},
                            pending_orders: {{ $metrics['today']['pending_orders'] }},
                            delivered: {{ $metrics['today']['delivered'] }}
                            },
                        month: {
                            orders: {{ $metrics['month']['orders'] }},
                            sales: {{ $metrics['month']['sales'] }},
                            sales_growth: {{ $metrics['month']['sales_growth'] }}
                            },
                        currency: '{{ $metrics['currency'] }}'
                    },

                    // Inicialización del componente
                    init() {
                        console.log('Dashboard Alpine.js initialized');
                        this.startAutoRefresh();

                        // Cleanup cuando se destruye el componente
                        this.$el.addEventListener('x-destroy', () => {
                            this.clearRefreshTimeout();
                        });
                    },

                    // Actualización manual de métricas
                    async refresh() {
                        if (this.loading) return;

                        this.loading = true;

                        try {
                            const response = await fetch('{{ route("panel.dashboard.metrics") }}', {
                                method: 'GET',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            });

                            const data = await response.json();

                            if (data.success) {
                                // Actualizar métricas
                                this.metrics = { ...this.metrics, ...data.metrics };
                                this.lastUpdated = data.updated_at;

                                console.log('Dashboard metrics updated successfully');

                                // Efecto visual de actualización
                                this.showUpdateEffect();
                            } else {
                                console.error('Failed to refresh metrics:', data.error);
                            }
                        } catch (error) {
                            console.error('Error refreshing dashboard:', error);
                        } finally {
                            this.loading = false;
                            this.restartAutoRefresh();
                        }
                    },

                    // Auto-refresh cada 5 minutos
                    startAutoRefresh() {
                        this.clearRefreshTimeout();
                        this.refreshTimeout = setTimeout(() => {
                            this.refresh();
                        }, 5 * 60 * 1000); // 5 minutos
                    },

                    // Reiniciar el timer de auto-refresh
                    restartAutoRefresh() {
                        this.clearRefreshTimeout();
                        this.startAutoRefresh();
                    },

                    // Limpiar timeout
                    clearRefreshTimeout() {
                        if (this.refreshTimeout) {
                            clearTimeout(this.refreshTimeout);
                            this.refreshTimeout = null;
                        }
                    },

                    // Efecto visual cuando se actualizan los datos
                    showUpdateEffect() {
                        // Usar Alpine.js para efecto visual
                        this.$nextTick(() => {
                            const elements = this.$el.querySelectorAll('[x-text*="metrics"]');
                            elements.forEach(el => {
                                el.classList.add('text-blue-600', 'transition-colors', 'duration-300');
                                setTimeout(() => {
                                    el.classList.remove('text-blue-600');
                                }, 2000);
                            });
                        });
                    }
                }
            }

            // Cleanup global cuando se sale de la página
            window.addEventListener('beforeunload', function () {
                // Alpine.js maneja esto automáticamente con x-destroy
            });
        </script>
    @endpush

@endsection