@extends('layouts.panel')

@section('content')

<h1 class="text-xl font-bold mb-4">Consumo del plan</h1>

@php
    $subscription = auth()->user()->store->subscription;
    $metadata = $subscription?->metadata ?? [];
    $limitsSnapshot = $subscription?->limits_snapshot ?? [];
    $planSnapshot = $metadata['plan_snapshot'] 
        ?? $limitsSnapshot['plan_snapshot'] 
        ?? $limitsSnapshot;
    
    $planName = $planSnapshot['name'] ?? 'Sin plan';
    $planPrice = $planSnapshot['price_monthly'] ?? 0;
    $planCurrency = $planSnapshot['currency'] ?? 'PEN';
    
    // Calcular uso actual
    $store = auth()->user()->store;
    $today = \Carbon\Carbon::today();
    $monthStart = \Carbon\Carbon::now()->startOfMonth();
    
    $receiptsUsed = \App\Models\OrderReceipt::where('store_id', $store->id)
        ->whereMonth('issued_at', $today->month)
        ->whereYear('issued_at', $today->year)
        ->count();
    
    $ordersUsed = \App\Models\Order::where('store_id', $store->id)
        ->whereMonth('created_at', $today->month)
        ->whereYear('created_at', $today->year)
        ->count();
    
    $usersCount = \App\Models\User::where('store_id', $store->id)->count();
    
    // Preparar límites para mostrar
    $limits = [];
    
    if (isset($planSnapshot['limits'])) {
        $limitsData = $planSnapshot['limits'];
        
        // Boletas por mes
        if (isset($limitsData['max_receipts_per_month'])) {
            $max = $limitsData['max_receipts_per_month'];
            $percent = $max ? round(($receiptsUsed / $max) * 100, 1) : 0;
            $limits[] = [
                'label' => 'Boletas por mes',
                'used' => $receiptsUsed,
                'max' => $max,
                'percent' => min($percent, 100),
            ];
        }
        
        // Órdenes por mes
        if (isset($limitsData['max_orders_per_month'])) {
            $max = $limitsData['max_orders_per_month'];
            $percent = $max ? round(($ordersUsed / $max) * 100, 1) : 0;
            $limits[] = [
                'label' => 'Órdenes por mes',
                'used' => $ordersUsed,
                'max' => $max,
                'percent' => min($percent, 100),
            ];
        }
        
        // Usuarios
        if (isset($limitsData['max_users'])) {
            $max = $limitsData['max_users'];
            $percent = $max ? round(($usersCount / $max) * 100, 1) : 0;
            $limits[] = [
                'label' => 'Usuarios',
                'used' => $usersCount,
                'max' => $max,
                'percent' => min($percent, 100),
            ];
        }
    }
@endphp

<x-card title="Plan actual">
    <p class="font-semibold text-lg">{{ $planName }}</p>
    <p class="text-sm text-gray-500">{{ $planCurrency }} {{ number_format($planPrice, 2) }} / mes</p>
</x-card>

@if(count($limits) > 0)
    <div class="mt-6 space-y-4">
        <h2 class="font-semibold mb-4">Consumo del mes</h2>
        
        @foreach($limits as $limit)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-medium">{{ $limit['label'] }}</span>
                    <span class="text-gray-600">
                        {{ $limit['used'] }} / {{ $limit['max'] ?? '∞' }}
                        @if($limit['max'])
                            ({{ $limit['percent'] }}%)
                        @endif
                    </span>
                </div>
                @if($limit['max'])
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div
                            class="h-3 rounded-full transition-all
                                {{ $limit['percent'] >= 90 ? 'bg-red-500' : ($limit['percent'] >= 70 ? 'bg-yellow-500' : 'bg-indigo-600') }}"
                            style="width: {{ min($limit['percent'], 100) }}%"
                        ></div>
                    </div>
                    @if($limit['percent'] >= 80)
                        <p class="text-xs text-gray-500 mt-1">
                            @if($limit['percent'] >= 100)
                                <span class="text-red-600 font-semibold">Límite alcanzado</span>
                            @else
                                <span class="text-yellow-600">Cerca del límite. Considera actualizar tu plan.</span>
                            @endif
                        </p>
                    @endif
                @else
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="h-3 rounded-full bg-green-500" style="width: 100%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Ilimitado</p>
                @endif
            </div>
        @endforeach
    </div>
@else
    <x-empty-state 
        title="Sin límites configurados" 
        description="Tu plan no tiene límites configurados o no hay información disponible." 
    />
@endif

@endsection

