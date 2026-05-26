@extends('layouts.panel')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Editar Producto: {{ $product->name }}</h1>
        <a href="{{ route('panel.products.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
            &larr; Volver
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 max-w-2xl mx-auto">
        <div class="p-6">
            <form x-data="{ loading: false }" @submit="loading = true" action="{{ route('panel.products.update', $product) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Producto *</label>
                    <input type="text" name="name" id="name" value="{{ $product->name }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Descripción *</label>
                    <textarea name="description" id="description" rows="4" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">{{ $product->description }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700">Precio (S/) *</label>
                        <input type="number" step="0.01" name="price" id="price" value="{{ $product->price }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                    </div>
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                        <input type="number" name="stock" id="stock" value="{{ $product->stock }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notas / Detalles (Opcional)</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">{{ $product->notes }}</textarea>
                </div>

                <div>
                    <span class="block text-sm font-medium text-gray-700 mb-2">Categorías</span>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto border border-gray-300 rounded-md p-2">
                        @forelse($categories as $id => $name)
                            <div class="flex items-center">
                                <input id="category_{{ $id }}" name="categories[]" value="{{ $id }}" type="checkbox"
                                    {{ $product->categories->contains($id) ? 'checked' : '' }}
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="category_{{ $id }}" class="ml-2 block text-sm text-gray-900">
                                    {{ $name }}
                                </label>
                            </div>
                        @empty
                            <p class="text-xs text-gray-500 col-span-2">No hay categorías creadas.</p>
                        @endforelse
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Imagen del Producto</label>
                    <div class="mt-2 flex items-center space-x-6">
                        @if($product->images->first())
                            <div class="flex-shrink-0">
                                <img class="h-16 w-16 object-cover rounded-md"
                                    src="{{ Storage::url($product->images->first()->path) }}" alt="Foto actual">
                                <p class="text-xs text-center text-gray-500 mt-1">Actual</p>
                            </div>
                        @endif

                        <div class="flex-1">
                            <input id="image" name="image" type="file" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100" accept="image/*">
                            <p class="text-xs text-gray-500 mt-1">Subir nueva imagen reemplazará la anterior.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-5">
                    <button type="submit" :disabled="loading"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!loading">Actualizar Producto</span>
                        <span x-show="loading" style="display: none;" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Procesando...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection