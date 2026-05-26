@extends('layouts.admin')

@section('title', 'Dashboard Administrativo')

@section('content')
<div class="space-y-8" x-data="adminDashboardComponent()">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Administrativo</h1>
            <p class="text-gray-600 mt-1">Visión general completa del sistema MiNegocioPe</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="text-sm text-gray-500" x-text="`Actualizado: ${lastUpdated}`"></div>
            <button
                @click="refresh()"
                :disabled="loading"
                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                :class="{ 'cursor-not-allowed': loading }">
                <svg class="h-4 w-4 mr-2" :class="{ 'animate-spin': loading }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span x-text="loading ? 'Actualizando...' : 'Actualizar'"></span>
            </button>
        </div>
    </div>

    <!-- System Alerts -->
    @if(!empty($systemAlerts))
    <div class="space-y-4">
        @foreach($systemAlerts as $alert)
        @php
            // Creamos un ID único basado en el título y el mensaje.
            // Si el mensaje cambia (ej: de "1 suscripción" a "2 suscripciones"), el ID cambia y la alerta vuelve a aparecer.
            $alertId = 'alert_' . Str::slug($alert['title']) . '_' . md5($alert['message']);
        @endphp
        <div x-data="{ dismissed: localStorage.getItem('{{ $alertId }}') === 'true' }"
             x-show="!dismissed"
             x-transition
             class="rounded-lg p-4 relative @if($alert['type'] === 'error') bg-red-50 border border-red-200 @elseif($alert['type'] === 'warning') bg-yellow-50 border border-yellow-200 @else bg-blue-50 border border-blue-200 @endif">
            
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
                    @if($alert['type'] === 'error')
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                        </svg>
                    @elseif($alert['type'] === 'warning')
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                    @else
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
                        </svg>
                    @endif
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium @if($alert['type'] === 'error') text-red-800 @elseif($alert['type'] === 'warning') text-yellow-800 @else text-blue-800 @endif">
                        {{ $alert['title'] }}
                    </h3>
                    <div class="mt-2 text-sm @if($alert['type'] === 'error') text-red-700 @elseif($alert['type'] === 'warning') text-yellow-700 @else text-blue-700 @endif">
                        {{ $alert['message'] }}
                    </div>
                    @if(isset($alert['action']))
                    <div class="mt-3">
                        <a href="{{ $alert['action']['url'] }}" class="text-sm font-medium @if($alert['type'] === 'error') text-red-600 hover:text-red-500 @elseif($alert['type'] === 'warning') text-yellow-600 hover:text-yellow-500 @else text-blue-600 hover:text-blue-500 @endif underline">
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

    <!-- System Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="metrics-grid">
        <!-- Stores -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Total Tiendas
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="metrics.system.stores.total">
                                {{ $systemMetrics['stores']['total'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="font-medium text-green-600" x-text="metrics.system.stores.active">{{ $systemMetrics['stores']['active'] }}</span>
                    <span class="text-gray-600"> activas, </span>
                    <span class="font-medium text-red-600" x-text="metrics.system.stores.inactive">{{ $systemMetrics['stores']['inactive'] }}</span>
                    <span class="text-gray-600"> inactivas</span>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Total Usuarios
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="metrics.system.users.total">
                                {{ $systemMetrics['users']['total'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="font-medium text-blue-600">{{ $systemMetrics['users']['owners'] }}</span>
                    <span class="text-gray-600"> owners, </span>
                    <span class="font-medium text-purple-600">{{ $systemMetrics['users']['admins'] }}</span>
                    <span class="text-gray-600"> admins</span>
                </div>
            </div>
        </div>

        <!-- Revenue Today -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Ingresos Hoy
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="`S/ ${parseFloat(metrics.system.orders.total_revenue_today).toFixed(2)}`">
                                S/ {{ number_format($systemMetrics['orders']['total_revenue_today'], 2) }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="font-medium text-gray-900" x-text="metrics.system.orders.total_today">{{ $systemMetrics['orders']['total_today'] }}</span>
                    <span class="text-gray-600"> pedidos hoy</span>
                </div>
            </div>
        </div>

        <!-- Subscriptions -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Suscripciones Activas
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="metrics.subscriptions.active">
                                {{ $subscriptionMetrics['active'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="font-medium text-orange-600">{{ $subscriptionMetrics['expiring_soon'] }}</span>
                    <span class="text-gray-600"> por vencer</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Growth Metrics -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Métricas de Crecimiento</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ $growthMetrics['stores_today'] }}</div>
                    <div class="text-sm text-gray-500">Tiendas hoy</div>
                    @if($growthMetrics['daily_growth'] > 0)
                        <div class="text-sm text-green-600 font-medium">+{{ $growthMetrics['daily_growth'] }}%</div>
                    @elseif($growthMetrics['daily_growth'] < 0)
                        <div class="text-sm text-red-600 font-medium">{{ $growthMetrics['daily_growth'] }}%</div>
                    @else
                        <div class="text-sm text-gray-500">Sin cambio</div>
                    @endif
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ $growthMetrics['stores_this_month'] }}</div>
                    <div class="text-sm text-gray-500">Tiendas este mes</div>
                    @if($growthMetrics['monthly_growth'] > 0)
                        <div class="text-sm text-green-600 font-medium">+{{ $growthMetrics['monthly_growth'] }}%</div>
                    @elseif($growthMetrics['monthly_growth'] < 0)
                        <div class="text-sm text-red-600 font-medium">{{ $growthMetrics['monthly_growth'] }}%</div>
                    @else
                        <div class="text-sm text-gray-500">Sin cambio</div>
                    @endif
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ number_format($subscriptionMetrics['estimated_monthly_revenue'], 0) }}</div>
                    <div class="text-sm text-gray-500">Ingresos mensuales estimados</div>
                    @if($growthMetrics['revenue_growth'] > 0)
                        <div class="text-sm text-green-600 font-medium">+{{ $growthMetrics['revenue_growth'] }}%</div>
                    @elseif($growthMetrics['revenue_growth'] < 0)
                        <div class="text-sm text-red-600 font-medium">{{ $growthMetrics['revenue_growth'] }}%</div>
                    @else
                        <div class="text-sm text-gray-500">Sin cambio</div>
                    @endif
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900">{{ $growthMetrics['conversion_rate'] }}%</div>
                    <div class="text-sm text-gray-500">Tasa de conversión</div>
                    <div class="text-xs text-gray-400">(Tiendas con pedidos)</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Activity (Left - 2/3) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Recent Stores -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-medium text-gray-900">Tiendas Recientes</h2>
                        <a href="{{ route('admin.stores.index') }}" class="text-sm text-blue-600 hover:text-blue-500">
                            Ver todas →
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tienda</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rubro</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registrada</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentActivity['recent_stores'] as $store)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $store['name'] }}</div>
                                    <div class="text-sm text-gray-500">{{ $store['slug'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $store['business_type'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $store['plan_name'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($store['is_active'])
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Activa
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Inactiva
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $store['created_at_human'] }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    No hay tiendas recientes
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Pedidos Recientes del Sistema</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pedido</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tienda</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentActivity['recent_orders'] as $order)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $order['id'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order['store_name'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order['customer_name'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order['currency'] }} {{ number_format($order['total'], 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        @if($order['status'] === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order['status'] === 'processing') bg-blue-100 text-blue-800
                                        @elseif($order['status'] === 'delivered') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($order['status']) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    No hay pedidos recientes
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-6">
            <!-- Subscription Distribution -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Distribución de Planes</h2>
                </div>
                <div class="p-6">
                    @if(!empty($subscriptionMetrics['plan_distribution']))
                        <div class="space-y-4">
                            @foreach($subscriptionMetrics['plan_distribution'] as $planName => $count)
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $planName }}</div>
                                    <div class="text-sm text-gray-500">{{ $count }} suscripciones</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $subscriptionMetrics['total_subscriptions'] > 0 ? round(($count / $subscriptionMetrics['total_subscriptions']) * 100, 1) : 0 }}%
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-gray-500">
                            <p class="text-sm">No hay suscripciones activas</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Image System Status -->
            <div class="bg-white shadow rounded-lg" id="image-system-status">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Estado del Sistema de Imágenes</h2>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <div class="flex justify-between text-sm font-medium text-gray-900 mb-1">
                            <span>Completitud del Sistema</span>
                            <span>{{ $imageSystemStatus['completion_percentage'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full @if($imageSystemStatus['completion_percentage'] == 100) bg-green-600 @elseif($imageSystemStatus['completion_percentage'] >= 80) bg-yellow-500 @else bg-red-600 @endif"
                                 style="width: {{ $imageSystemStatus['completion_percentage'] }}%"></div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Total requeridas:</span>
                            <span class="font-medium">{{ $imageSystemStatus['total_required'] }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Disponibles:</span>
                            <span class="font-medium text-green-600">{{ $imageSystemStatus['total_existing'] }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Faltantes:</span>
                            <span class="font-medium text-red-600">{{ $imageSystemStatus['total_missing'] }}</span>
                        </div>
                    </div>

                    @if($imageSystemStatus['total_missing'] > 0)
                    <div class="mt-4 p-3 bg-yellow-50 rounded-md">
                        <p class="text-sm text-yellow-800">
                            <strong>Atención:</strong> Faltan imágenes por defecto. Las tiendas pueden no mostrar correctamente.
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Acciones Rápidas</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('admin.users.create') }}"
                           class="w-full flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                            <svg class="mr-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Crear Usuario
                        </a>
                        <a href="{{ route('admin.stores.index') }}"
                           class="w-full flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                            <svg class="mr-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Gestionar Tiendas
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           class="w-full flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                            <svg class="mr-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Gestionar Usuarios
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function adminDashboardComponent() {
    return {
        // Estado del componente
        loading: false,
        refreshTimeout: null,
        lastUpdated: '{{ now()->format("H:i:s") }}',

        // Métricas iniciales desde el servidor
        metrics: {
            system: {
                stores: {
                    total: {{ $systemMetrics['stores']['total'] }},
                    active: {{ $systemMetrics['stores']['active'] }},
                    inactive: {{ $systemMetrics['stores']['inactive'] }}
                },
                users: {
                    total: {{ $systemMetrics['users']['total'] }},
                    active: {{ $systemMetrics['users']['active'] }},
                    banned: {{ $systemMetrics['users']['banned'] }}
                },
                orders: {
                    total_today: {{ $systemMetrics['orders']['total_today'] }},
                    total_revenue_today: {{ $systemMetrics['orders']['total_revenue_today'] }}
                }
            },
            subscriptions: {
                active: {{ $subscriptionMetrics['active'] }},
                expired: {{ $subscriptionMetrics['expired'] }},
                trial: {{ $subscriptionMetrics['trial'] }}
            }
        },

        // Inicialización del componente
        init() {
            console.log('Admin Dashboard Alpine.js initialized');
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
                const response = await fetch('{{ route("admin.dashboard.metrics") }}', {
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

                    console.log('Admin dashboard metrics updated successfully');

                    // Efecto visual de actualización
                    this.showUpdateEffect();
                } else {
                    console.error('Failed to refresh admin metrics:', data.error);
                }
            } catch (error) {
                console.error('Error refreshing admin dashboard:', error);
            } finally {
                this.loading = false;
                this.restartAutoRefresh();
            }
        },

        // Auto-refresh cada 10 minutos
        startAutoRefresh() {
            this.clearRefreshTimeout();
            this.refreshTimeout = setTimeout(() => {
                this.refresh();
            }, 10 * 60 * 1000); // 10 minutos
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
window.addEventListener('beforeunload', function() {
    // Alpine.js maneja esto automáticamente con x-destroy
});
</script>
@endpush

@endsection
