@extends('layouts.admin')

@section('title', 'Editar Tienda')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Editar Tienda</h1>
            <p class="text-gray-600 mt-1">Actualiza la información de {{ $store->name }}</p>
        </div>
        <a href="{{ route('admin.stores.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver al listado
        </a>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">
                    Hay {{ $errors->count() }} error(es) con los datos enviados:
                </h3>
                <div class="mt-2 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.stores.update', $store) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Información Básica -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Información de la Tienda
                </h2>
            </div>
            <p class="text-sm text-gray-600 mb-6">Datos básicos de identificación de la tienda</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre de la Tienda <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name', $store->name) }}"
                           required
                           placeholder="Ej: Mi Bodega del Centro"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug (URL) -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                        Slug (URL) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text"
                               name="slug"
                               id="slug"
                               value="{{ old('slug', $store->slug) }}"
                               required
                               placeholder="mi-bodega-centro"
                               pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('slug') border-red-500 @enderror">
                    </div>
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @else
                        <p class="mt-1 text-xs text-gray-500">
                            URL: <code class="bg-gray-100 px-1 py-0.5 rounded" id="slug-preview">{{ old('slug', $store->slug) }}</code>.minegocio.pe
                        </p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Solo letras minúsculas, números y guiones</p>
                </div>

                <!-- RUC -->
                <div>
                    <label for="ruc" class="block text-sm font-medium text-gray-700 mb-2">
                        RUC <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="ruc"
                           id="ruc"
                           value="{{ old('ruc', $store->ruc) }}"
                           required
                           placeholder="20123456789"
                           pattern="[0-9]{11}"
                           maxlength="11"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('ruc') border-red-500 @enderror">
                    @error('ruc')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @else
                        <p class="mt-1 text-xs text-gray-500">11 dígitos numéricos</p>
                    @enderror
                </div>

                <!-- Categoría de Negocio -->
                <div>
                    <label for="business_category" class="block text-sm font-medium text-gray-700 mb-2">
                        Categoría de Negocio <span class="text-red-500">*</span>
                    </label>
                    <select name="business_category"
                            id="business_category"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('business_category') border-red-500 @enderror">
                        <option value="">Selecciona una categoría</option>
                        <option value="restaurante" {{ old('business_category', $store->business_category) === 'restaurante' ? 'selected' : '' }}>Restaurante</option>
                        <option value="tienda" {{ old('business_category', $store->business_category) === 'tienda' ? 'selected' : '' }}>Tienda</option>
                        <option value="farmacia" {{ old('business_category', $store->business_category) === 'farmacia' ? 'selected' : '' }}>Farmacia</option>
                        <option value="bodega" {{ old('business_category', $store->business_category) === 'bodega' ? 'selected' : '' }}>Bodega</option>
                        <option value="otros" {{ old('business_category', $store->business_category) === 'otros' ? 'selected' : '' }}>Otros</option>
                    </select>
                    @error('business_category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Estado -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Estado Actual
                    </label>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-2 rounded-lg {{ $store->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $store->is_active ? '✓ Activa' : '✗ Inactiva' }}
                        </span>
                        <span class="text-xs text-gray-500">
                            Usa el botón de abajo para cambiar el estado
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información de Contacto -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Datos de Contacto
                </h2>
            </div>
            <p class="text-sm text-gray-600 mb-6">Información de contacto y ubicación</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Dirección -->
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Dirección
                    </label>
                    <input type="text"
                           name="address"
                           id="address"
                           value="{{ old('address', $store->address) }}"
                           placeholder="Av. Los Pinos 123, Lima"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('address') border-red-500 @enderror">
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teléfono -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Teléfono
                    </label>
                    <input type="text"
                           name="phone"
                           id="phone"
                           value="{{ old('phone', $store->phone) }}"
                           placeholder="999 888 777"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Plan Actual -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    Plan de Suscripción
                </h2>
            </div>

            @if($store->subscription)
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg p-4 border border-indigo-200 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $store->subscription->plan->name }}</h3>
                        <p class="text-sm text-gray-600 mt-1">S/ {{ number_format($store->subscription->plan->price, 2) }}/mes</p>
                        <div class="flex items-center space-x-2 mt-2">
                            <span class="px-2 py-1 text-xs rounded-full {{ $store->subscription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($store->subscription->status->value ?? $store->subscription->status) }}
                            </span>
                            <span class="text-xs text-gray-500">
                                Desde {{ $store->subscription->starts_at->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="button"
                                onclick="document.getElementById('change-plan-modal').classList.remove('hidden')"
                                class="px-4 py-2 bg-white border border-indigo-300 text-indigo-700 rounded-lg hover:bg-indigo-50 transition-colors text-sm font-medium">
                            Cambiar Plan
                        </button>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-8 bg-yellow-50 rounded-lg border border-yellow-200">
                <svg class="mx-auto h-12 w-12 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="mt-2 text-sm text-gray-700 font-medium">Esta tienda no tiene un plan asignado</p>
            </div>
            @endif
        </div>

        <!-- Imágenes Actuales y Nuevas -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Imágenes de la Tienda
                </h2>
            </div>
            <p class="text-sm text-gray-600 mb-6">Actualiza las imágenes de la tienda (opcional)</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Logo Actual y Nuevo -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo Actual</label>
                    @if($store->logo_path)
                    <div class="mb-3 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <img src="{{ asset('storage/' . $store->logo_path) }}"
                             alt="Logo actual"
                             class="h-24 w-24 object-contain mx-auto">
                    </div>
                    @else
                    <div class="mb-3 p-4 bg-gray-50 rounded-lg border border-gray-200 text-center">
                        <p class="text-sm text-gray-500">Sin logo</p>
                    </div>
                    @endif

                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">
                        Subir Nuevo Logo
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition-colors">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="logo" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500">
                                    <span>Sube un archivo</span>
                                    <input id="logo" name="logo" type="file" class="sr-only" accept="image/jpeg,image/png,image/jpg,image/gif">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF hasta 2MB</p>
                        </div>
                    </div>
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hero Image Actual y Nueva -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Imagen de Portada Actual</label>
                    @if($store->hero_image_path)
                    <div class="mb-3 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <img src="{{ asset('storage/' . $store->hero_image_path) }}"
                             alt="Hero actual"
                             class="h-24 w-full object-cover rounded">
                    </div>
                    @else
                    <div class="mb-3 p-4 bg-gray-50 rounded-lg border border-gray-200 text-center">
                        <p class="text-sm text-gray-500">Sin imagen de portada</p>
                    </div>
                    @endif

                    <label for="hero_image" class="block text-sm font-medium text-gray-700 mb-2">
                        Subir Nueva Imagen de Portada
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition-colors">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="hero_image" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500">
                                    <span>Sube un archivo</span>
                                    <input id="hero_image" name="hero_image" type="file" class="sr-only" accept="image/jpeg,image/png,image/jpg,image/gif">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF hasta 5MB</p>
                        </div>
                    </div>
                    @error('hero_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Usuarios Asociados -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Usuarios Asociados
                </h2>
            </div>

            @if($store->users->count() > 0)
            <div class="space-y-3">
                @foreach($store->users as $user)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-center space-x-4">
                        <div class="h-12 w-12 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-indigo-600 font-semibold text-sm">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">{{ $user->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 mt-1 inline-block">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="px-3 py-2 text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                            Ver usuario
                        </a>
                        <form method="POST" action="{{ route('admin.stores.detach-user', [$store, $user]) }}"
                              onsubmit="return confirm('¿Estás seguro de desvincular este usuario de la tienda?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-2 text-sm text-red-600 hover:text-red-800 font-medium">
                                Desvincular
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <p class="mt-2 text-sm text-gray-500">No hay usuarios asociados a esta tienda</p>
                <p class="text-xs text-gray-400 mt-1">Puedes asociar usuarios desde la gestión de usuarios</p>
            </div>
            @endif
        </div>

        <!-- Configuración Fiscal -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" x-data="{ chargesTax: {{ old('charges_tax', $store->charges_tax ? 'true' : 'false') }} }">
            <div class="flex items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Configuración Fiscal (IGV)
                </h2>
            </div>
            <p class="text-sm text-gray-600 mb-6">Configura cómo se aplica el IGV en esta tienda</p>

            <div class="space-y-6">
                <!-- Región Fiscal -->
                <div>
                    <label for="tax_region" class="block text-sm font-medium text-gray-700 mb-2">
                        Región Fiscal <span class="text-red-500">*</span>
                    </label>
                    <select name="tax_region"
                            id="tax_region"
                            required
                            @change="if($event.target.value === 'selva') { chargesTax = false; }"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('tax_region') border-red-500 @enderror">
                        <option value="costa" {{ old('tax_region', $store->tax_region) === 'costa' ? 'selected' : '' }}>Costa / Sierra</option>
                        <option value="selva" {{ old('tax_region', $store->tax_region) === 'selva' ? 'selected' : '' }}>Selva (Exonerado automáticamente)</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">
                        💡 La región Selva está automáticamente exonerada de IGV según ley peruana
                    </p>
                    @error('tax_region')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cobra IGV -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox"
                               name="charges_tax"
                               value="1"
                               x-model="chargesTax"
                               {{ old('charges_tax', $store->charges_tax) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <span class="ml-2 text-sm font-medium text-gray-700">¿La tienda cobra IGV?</span>
                    </label>
                    <p class="mt-1 ml-6 text-xs text-gray-500">
                        Si está desactivado, los precios NO incluirán IGV en el checkout
                    </p>
                </div>

                <!-- Tasa de IGV -->
                <div x-show="chargesTax">
                    <label for="tax_rate" class="block text-sm font-medium text-gray-700 mb-2">
                        Tasa de IGV (%)
                    </label>
                    <div class="relative">
                        <input type="number"
                               name="tax_rate"
                               id="tax_rate"
                               value="{{ old('tax_rate', $store->tax_rate ?? 18.00) }}"
                               step="0.01"
                               min="0"
                               max="100"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('tax_rate') border-red-500 @enderror">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">%</span>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">
                        Tasa estándar en Perú: 18%
                    </p>
                    @error('tax_rate')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Información adicional -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">
                                ℹ️ Importante sobre precios
                            </h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>• Los precios de productos son <strong>siempre el precio base</strong></p>
                                <p>• El IGV se <strong>suma automáticamente</strong> en el checkout si está activado</p>
                                <p>• Los pedidos existentes NO se recalculan al cambiar esta configuración</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Redes Sociales --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    Redes Sociales
                </h2>
            </div>
            <p class="text-sm text-gray-600 mb-6">Configura los enlaces a tus redes sociales. Aparecerán en el header de tu tienda.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Instagram --}}
                <div>
                    <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        Instagram
                    </label>
                    <input type="url"
                           name="instagram_url"
                           id="instagram_url"
                           value="{{ old('instagram_url', $store->instagram_url) }}"
                           placeholder="https://instagram.com/tu_tienda"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">URL completa de tu perfil de Instagram</p>
                </div>

                {{-- Facebook --}}
                <div>
                    <label for="facebook_url" class="block text-sm font-medium text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook
                    </label>
                    <input type="url"
                           name="facebook_url"
                           id="facebook_url"
                           value="{{ old('facebook_url', $store->facebook_url) }}"
                           placeholder="https://facebook.com/tu_tienda"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">URL completa de tu página de Facebook</p>
                </div>

                {{-- Twitter --}}
                <div>
                    <label for="twitter_url" class="block text-sm font-medium text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                        Twitter / X
                    </label>
                    <input type="url"
                           name="twitter_url"
                           id="twitter_url"
                           value="{{ old('twitter_url', $store->twitter_url) }}"
                           placeholder="https://twitter.com/tu_tienda"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">URL completa de tu perfil de Twitter/X</p>
                </div>

                {{-- TikTok --}}
                <div>
                    <label for="tiktok_url" class="block text-sm font-medium text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/>
                        </svg>
                        TikTok
                    </label>
                    <input type="url"
                           name="tiktok_url"
                           id="tiktok_url"
                           value="{{ old('tiktok_url', $store->tiktok_url) }}"
                           placeholder="https://tiktok.com/@tu_tienda"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-gray-500">URL completa de tu perfil de TikTok</p>
                </div>
            </div>
        </div>

        <!-- Botón Guardar Principal -->
        <div class="flex justify-end pt-4">
            <button type="submit"
                    class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                Guardar Cambios
            </button>
        </div>
    </form>

    <hr class="border-gray-200">

    <!-- Zona de Peligro / Acciones Adicionales -->
    <div class="bg-gray-50 rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Acciones de la Zona de Riesgo</h3>
        <div class="flex flex-wrap gap-4 items-center justify-between">
            <div class="text-sm text-gray-500">
                Estas acciones afectan la disponibilidad de la tienda.
            </div>
            
            <div class="flex gap-4">
                <!-- Toggle Active -->
                <form method="POST" action="{{ route('admin.stores.toggle', $store) }}"
                      onsubmit="return confirm('¿Estás seguro de cambiar el estado de esta tienda?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 {{ $store->is_active ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' : 'bg-green-100 text-green-800 hover:bg-green-200' }} rounded-lg font-medium transition-colors border {{ $store->is_active ? 'border-yellow-200' : 'border-green-200' }}">
                        {{ $store->is_active ? '⚠️ Desactivar Tienda' : '✅ Activar Tienda' }}
                    </button>
                </form>

                <!-- Delete -->
                <form method="POST" action="{{ route('admin.stores.destroy', $store) }}"
                      onsubmit="return confirm('¿Estás seguro de eliminar esta tienda? Esta acción no se puede deshacer.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-100 text-red-800 border border-red-200 rounded-lg hover:bg-red-200 transition-colors font-medium">
                        🗑️ Eliminar Tienda
                    </button>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Cambio de Plan -->
    <div id="change-plan-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="document.getElementById('change-plan-modal').classList.add('hidden')"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="{{ route('admin.stores.update-plan', $store) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Cambiar Plan de Suscripción
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 mb-4">
                                        Selecciona el nuevo plan para esta tienda. El cambio será inmediato y se recalcularán los límites.
                                    </p>
                                    
                                    <div class="space-y-4">
                                        @foreach($plans as $plan)
                                        <div class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 cursor-pointer" onclick="document.getElementById('plan_{{ $plan->id }}').checked = true">
                                            <div class="flex items-center">
                                                <input id="plan_{{ $plan->id }}" name="plan_id" type="radio" value="{{ $plan->id }}" 
                                                    {{ $store->subscription && $store->subscription->plan_id == $plan->id ? 'checked' : '' }}
                                                    class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                                                <label for="plan_{{ $plan->id }}" class="ml-3 block text-sm font-medium text-gray-700 cursor-pointer">
                                                    {{ $plan->name }}
                                                </label>
                                            </div>
                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $plan->currency }} {{ number_format($plan->price_monthly, 2) }}
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Confirmar Cambio
                        </button>
                        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="document.getElementById('change-plan-modal').classList.add('hidden')">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
