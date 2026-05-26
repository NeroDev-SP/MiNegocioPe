@extends('layouts.panel')

@section('content')

<h1 class="text-xl font-bold mb-4">Centro de actividad</h1>

<!-- Filtros -->
<x-card class="mb-4">
    <form method="GET" action="{{ route('panel.activity.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
            <select name="category" class="w-full rounded-lg border-gray-300">
                <option value="all" {{ request('category') === 'all' || !request('category') ? 'selected' : '' }}>Todos</option>
                <option value="billing" {{ request('category') === 'billing' ? 'selected' : '' }}>Facturación</option>
                <option value="receipts" {{ request('category') === 'receipts' ? 'selected' : '' }}>Boletas</option>
                <option value="subscription" {{ request('category') === 'subscription' ? 'selected' : '' }}>Suscripción</option>
                <option value="security" {{ request('category') === 'security' ? 'selected' : '' }}>Seguridad</option>
            </select>
        </div>

        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Período</label>
            <select name="days" class="w-full rounded-lg border-gray-300">
                <option value="7" {{ request('days') == '7' ? 'selected' : '' }}>Últimos 7 días</option>
                <option value="30" {{ request('days') == '30' || !request('days') ? 'selected' : '' }}>Últimos 30 días</option>
                <option value="90" {{ request('days') == '90' ? 'selected' : '' }}>Últimos 90 días</option>
            </select>
        </div>

        <div class="flex items-end">
            <button type="submit" class="w-full md:w-auto px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Filtrar
            </button>
        </div>
    </form>
</x-card>

@if($activities->isEmpty())
    <x-empty-state
        title="No hay actividad"
        description="Aquí verás el historial de todas las acciones importantes en tu tienda."
    />
@else
    <!-- MOBILE -->
    <div class="space-y-3 md:hidden">
        @foreach($activities as $activity)
            <x-activity-item :activity="$activity" />
        @endforeach
    </div>

    <!-- DESKTOP -->
    <div class="hidden md:block bg-white rounded-lg shadow overflow-hidden">
        <div class="divide-y">
            @foreach($activities as $activity)
                <x-activity-item :activity="$activity" :compact="true" />
            @endforeach
        </div>
    </div>

    <div class="mt-4">
        {{ $activities->links() }}
    </div>
@endif

@endsection
