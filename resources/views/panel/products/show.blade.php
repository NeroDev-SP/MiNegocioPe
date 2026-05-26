@extends('layouts.panel')

@section('title', 'Detalle de Producto - ' . auth()->user()->store->name)

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detalle de Producto: {{ $product->name }}</h1>
        <div class="space-x-2">
            <a href="{{ route('panel.products.edit', $product) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-md transition-colors duration-200">
                Editar Producto
            </a>
            <a href="{{ route('panel.products.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium ml-4">
                &larr; Volver
            </a>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 max-w-3xl mx-auto overflow-hidden">
        @if($product->images->first())
            <div class="w-full h-64 bg-gray-50 flex items-center justify-center border-b border-gray-200 p-4">
                <img class="max-h-full object-contain drop-shadow-md rounded"
                    src="{{ Storage::url($product->images->first()->path) }}" alt="{{ $product->name }}">
            </div>
        @else
            <div class="w-full h-64 bg-gray-50 flex items-center justify-center border-b border-gray-200">
                <div class="text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="mt-2 text-sm font-medium">Sin imagen</p>
                </div>
            </div>
        @endif

        <div class="p-8 space-y-8">
            <!-- Basic Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nombre</h3>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $product->name }}</p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">SKU</h3>
                    <p class="mt-1 text-base text-gray-900">{{ $product->sku ?: 'No especificado' }}</p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Precio</h3>
                    <p class="mt-1 text-xl font-bold text-gray-900">S/ {{ number_format($product->price, 2) }}</p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Stock Disponible</h3>
                    <div class="mt-2">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $product->stock > 5 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->stock }} unidades
                        </span>
                    </div>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado en Tienda</h3>
                    <div class="mt-2">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $product->is_active ? 'Activo (Visible)' : 'Inactivo (Oculto)' }}
                        </span>
                    </div>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Categorías</h3>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse($product->categories as $category)
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $category->name }}
                            </span>
                        @empty
                            <span class="text-sm text-gray-500">Sin categorías asignadas</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="border-t border-gray-200 pt-8">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Descripción General</h3>
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                    <p class="text-base text-gray-700 whitespace-pre-wrap leading-relaxed">{{ $product->description }}</p>
                </div>
            </div>

            <!-- Notes -->
            @if($product->notes)
            <div class="border-t border-gray-200 pt-8">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Notas / Detalles Internos Adicionales</h3>
                <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-100">
                    <p class="text-base text-gray-700 whitespace-pre-wrap leading-relaxed">{{ $product->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
