@extends('layouts.panel')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Metadatos del Negocio</h1>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 max-w-3xl mx-auto">
        <div class="p-6">
            <form action="{{ route('panel.settings.update') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Logo Section -->
                <div class="flex items-center space-x-6 border-b border-gray-200 pb-6">
                    <div class="flex-shrink-0">
                        @if($store->logo_path)
                            <img class="h-24 w-24 object-contain rounded-full border border-gray-200"
                                src="{{ Storage::url($store->logo_path) }}" alt="Logo actual">
                        @else
                            <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
                                <span class="text-xs">Sin Logo</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700">Logo de la Tienda</label>
                        <input type="file" name="logo" class="mt-2 block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-indigo-50 file:text-indigo-700
                                hover:file:bg-indigo-100" accept="image/*">
                        <p class="mt-1 text-xs text-gray-500">Formato cuadrado recomendado (PNG, JPG).</p>
                    </div>
                </div>

                <!-- Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nombre de la Tienda *</label>
                        <input type="text" name="name" id="name" value="{{ $store->name }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700">URL Personalizada (Slug) *</label>
                        <div class="mt-1 flex rounded-md shadow-sm">
                            <span
                                class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                minegocio.pe/
                            </span>
                            <input type="text" name="slug" id="slug" value="{{ $store->slug }}" required
                                class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-r-md focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border">
                        </div>
                    </div>

                    <div class="col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700">Descripción Corta</label>
                        <textarea name="description" id="description" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border"
                            placeholder="Vendemos la mejor ropa urbana de Lima...">{{ $store->description }}</textarea>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Información de Contacto</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="whatsapp" class="block text-sm font-medium text-gray-700">WhatsApp (Para Pedidos)
                                *</label>
                            <input type="text" name="whatsapp" id="whatsapp" value="{{ $store->whatsapp }}"
                                placeholder="51999999999"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                            <p class="mt-1 text-xs text-gray-500">Sin espacios ni símbolos. Ej: 51987654321</p>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono (Opcional)</label>
                            <input type="text" name="phone" id="phone" value="{{ $store->phone }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700">Ciudad</label>
                            <input type="text" name="city" id="city" value="{{ $store->city }}" placeholder="Lima, Perú"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">Dirección</label>
                            <input type="text" name="address" id="address" value="{{ $store->address }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                        </div>
                    </div>
                </div>

                <div class="pt-5 border-t border-gray-200">
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection