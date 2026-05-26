@extends('layouts.panel')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Categorías</h1>
        <a href="{{ route('panel.categories.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
            + Nueva Categoría
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nombre
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Productos
                        </th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Acciones</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($categories as $category)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $category->products_count }} productos
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('panel.categories.edit', $category) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</a>
                                <form action="{{ route('panel.categories.destroy', $category) }}" method="POST"
                                    class="inline-block" onsubmit="return confirm('¿Estás seguro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                                <p class="text-lg font-medium">No hay categorías.</p>
                                <p class="text-sm mb-4">Organiza tus productos creando categorías.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Stacked List -->
        <div class="md:hidden">
            <ul class="divide-y divide-gray-200">
                @forelse($categories as $category)
                    <li class="p-4 flex justify-between items-center">
                        <div>
                            <div class="text-sm font-bold text-gray-900">{{ $category->name }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $category->products_count }} productos</div>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('panel.categories.edit', $category) }}"
                                class="text-indigo-600 text-xs font-bold uppercase tracking-wide hover:underline">
                                Editar
                            </a>
                            <form action="{{ route('panel.categories.destroy', $category) }}" method="POST" class="inline-block"
                                onsubmit="return confirm('¿Estás seguro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-600 text-xs font-bold uppercase tracking-wide hover:underline">Borrar</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="p-6 text-center text-gray-500">
                        <p class="text-lg font-medium">No hay categorías.</p>
                    </li>
                @endforelse
            </ul>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $categories->links() }}
        </div>
    </div>
@endsection