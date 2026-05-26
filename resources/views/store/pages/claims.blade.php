@extends('layouts.store')

@section('content')
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-gray-900">Libro de Reclamaciones</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Conforme a lo establecido en el Código de Protección y Defensa del Consumidor.
                    </p>
                </div>
                <div class="px-4 py-5 sm:p-6 space-y-6">

                    <!-- Datos del Proveedor -->
                    <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                        <h3 class="text-sm font-medium text-gray-900 uppercase tracking-wider mb-2">1. Identificación del
                            Proveedor</h3>
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Nombre Comercial</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $store->name }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">RUC / DNI</dt>
                                <dd class="mt-1 text-sm text-gray-900">10123456789 (Simulado)</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Dirección</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $store->address ?? 'Dirección no registrada' }},
                                    {{ $store->city ?? 'Lima' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Formulario -->
                    <form action="#" method="POST" class="space-y-6"
                        onsubmit="event.preventDefault(); alert('Esta es una demostración. En producción, esto enviaría un correo al vendedor.');">

                        <div>
                            <h3 class="text-sm font-medium text-gray-900 uppercase tracking-wider mb-4">2. Identificación
                                del Consumidor</h3>
                            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                <div class="sm:col-span-3">
                                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre
                                        Completo</label>
                                    <input type="text" name="name" id="name"
                                        class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="document" class="block text-sm font-medium text-gray-700">DNI / CE</label>
                                    <input type="text" name="document" id="document"
                                        class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="email" class="block text-sm font-medium text-gray-700">Correo
                                        Electrónico</label>
                                    <input type="email" name="email" id="email"
                                        class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>

                                <div class="sm:col-span-3">
                                    <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono</label>
                                    <input type="text" name="phone" id="phone"
                                        class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-900 uppercase tracking-wider mb-4">3. Detalle de
                                Reclamación</h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                                    <div class="flex items-center space-x-4">
                                        <div class="flex items-center">
                                            <input id="reclamo" name="type" type="radio"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                                            <label for="reclamo" class="ml-2 block text-sm text-gray-700">Reclamo
                                                (Disconformidad con producto/servicio)</label>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4 mt-2">
                                        <div class="flex items-center">
                                            <input id="queja" name="type" type="radio"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                                            <label for="queja" class="ml-2 block text-sm text-gray-700">Queja
                                                (Disconformidad con atención al público)</label>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="details" class="block text-sm font-medium text-gray-700">Detalle</label>
                                    <textarea id="details" name="details" rows="4"
                                        class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border border-gray-300 rounded-md"
                                        placeholder="Describa los hechos..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="pt-5">
                            <button type="submit"
                                class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Enviar Reclamo
                            </button>
                        </div>

                    </form>
                </div>
                <div class="px-4 py-4 sm:px-6 bg-gray-50 border-t border-gray-200">
                    <p class="text-xs text-gray-500 text-center">
                        Su reclamo será atendido en un plazo máximo de 15 días hábiles.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection