@extends('layouts.admin')

@section('title', 'Crear Usuario y Tienda')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Crear Usuario y Tienda</h1>
            <p class="text-gray-600 mt-1">Crea un usuario con su tienda asociada y plan asignado</p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver
        </a>
    </div>

    <!-- Formulario -->
    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="create_store" value="1">

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h3 class="text-red-800 font-bold mb-2">Errores de validación:</h3>
                <ul class="list-disc list-inside text-red-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Sección: Información del Usuario -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Información del Usuario
                </h2>
                <p class="text-indigo-100 text-sm mt-1">Datos de acceso al sistema</p>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre completo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre Completo <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror"
                               placeholder="Ej: Juan Pérez García">
                        @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror"
                               placeholder="usuario@ejemplo.com">
                        @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Teléfono / WhatsApp -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Teléfono / WhatsApp
                        </label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="999 888 777">
                        @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rol -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Rol <span class="text-red-500">*</span>
                        </label>
                        <select name="role"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner (Dueño de tienda)</option>
                            <option value="seller" {{ old('role') === 'seller' ? 'selected' : '' }}>Seller (Vendedor)</option>
                        </select>
                        @error('role')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contraseña (opcional - se genera automáticamente) -->
                    <!-- Contraseña -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Contraseña (opcional)
                        </label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror"
                               placeholder="Dejar vacío para generar automáticamente">
                        @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @else
                        <p class="text-gray-500 text-xs mt-1">
                            💡 Mínimo 8 caracteres. Si se deja vacío, se generará automáticamente
                        </p>
                        @enderror
                    </div>

                    <!-- Confirmar Contraseña -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Confirmar Contraseña
                        </label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Confirma la contraseña">
                        <p class="text-gray-500 text-xs mt-1">
                            Requerido solo si ingresaste una contraseña
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección: Información de la Tienda -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-cyan-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Información de la Tienda
                </h2>
                <p class="text-blue-100 text-sm mt-1">Datos del negocio y ubicación</p>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre de la tienda -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre de la Tienda <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="store_name"
                               value="{{ old('store_name') }}"
                               required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('store_name') border-red-500 @enderror"
                               placeholder="Ej: La Casa del Emprendedor">
                        @error('store_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug (URL de la tienda) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Slug (URL) <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center">
                            <input type="text"
                                   name="slug"
                                   value="{{ old('slug') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('slug') border-red-500 @enderror"
                                   placeholder="mi-tienda-demo">
                        </div>
                        <p class="text-gray-500 text-xs mt-1">
                            🌐 Solo letras minúsculas, números y guiones. Ej: <code class="bg-gray-100 px-1 py-0.5 rounded">mi-tienda.minegocio.pe</code>
                        </p>
                        @error('slug')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- RUC -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            RUC <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="ruc"
                               value="{{ old('ruc') }}"
                               required
                               maxlength="20"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('ruc') border-red-500 @enderror"
                               placeholder="20123456789">
                        @error('ruc')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tipo de Negocio -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tipo de Negocio <span class="text-red-500">*</span>
                        </label>
                        <select name="business_category"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Selecciona un rubro...</option>
                            @foreach($businessTypes as $type)
                            <option value="{{ $type->value }}" {{ old('business_category') === $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                            @endforeach
                        </select>
                        <p class="text-gray-500 text-xs mt-1">
                            🎨 Las imágenes se asignarán automáticamente según el rubro seleccionado
                        </p>
                        @error('business_category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Dirección -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Dirección Completa
                        </label>
                        <input type="text"
                               name="address"
                               value="{{ old('address') }}"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Av. Los Emprendedores 123, Oficina 456">
                        @error('address')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ciudad -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Ciudad
                        </label>
                        <input type="text"
                               name="store_city"
                               value="{{ old('store_city') }}"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Lima">
                        @error('store_city')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Región -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Región / Departamento
                        </label>
                        <input type="text"
                               name="store_region"
                               value="{{ old('store_region') }}"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Lima">
                        @error('store_region')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- País -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            País <span class="text-red-500">*</span>
                        </label>
                        <select name="store_country"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="PE" {{ old('store_country', 'PE') === 'PE' ? 'selected' : '' }}>🇵🇪 Perú</option>
                            <option value="CO" {{ old('store_country') === 'CO' ? 'selected' : '' }}>🇨🇴 Colombia</option>
                            <option value="MX" {{ old('store_country') === 'MX' ? 'selected' : '' }}>🇲🇽 México</option>
                            <option value="CL" {{ old('store_country') === 'CL' ? 'selected' : '' }}>🇨🇱 Chile</option>
                            <option value="AR" {{ old('store_country') === 'AR' ? 'selected' : '' }}>🇦🇷 Argentina</option>
                        </select>
                        @error('store_country')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección: Contacto de la Tienda -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Información de Contacto
                </h2>
                <p class="text-green-100 text-sm mt-1">Datos para comunicación con clientes</p>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Teléfono de la tienda -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Teléfono de la Tienda <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('phone') border-red-500 @enderror"
                               placeholder="999 888 777">
                        @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- WhatsApp -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            WhatsApp
                        </label>
                        <input type="text"
                               name="store_whatsapp"
                               value="{{ old('store_whatsapp') }}"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="999 888 777">
                        <p class="text-gray-500 text-xs mt-1">
                            💬 Si está vacío, se usará el teléfono de la tienda
                        </p>
                        @error('store_whatsapp')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email de la tienda -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email de la Tienda <span class="text-red-500">*</span>
                        </label>
                        <input type="email"
                               name="store_email"
                               value="{{ old('store_email') }}"
                               required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('store_email') border-red-500 @enderror"
                               placeholder="contacto@mitienda.pe">
                        @error('store_email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección: Configuración Regional y Plan -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-500 to-orange-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Configuración Regional y Plan
                </h2>
                <p class="text-yellow-100 text-sm mt-1">Moneda, zona horaria y suscripción</p>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Moneda -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Moneda <span class="text-red-500">*</span>
                        </label>
                        <select name="currency"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="PEN" {{ old('currency', 'PEN') === 'PEN' ? 'selected' : '' }}>PEN - Soles (S/)</option>
                            <option value="USD" {{ old('currency') === 'USD' ? 'selected' : '' }}>USD - Dólares ($)</option>
                            <option value="EUR" {{ old('currency') === 'EUR' ? 'selected' : '' }}>EUR - Euros (€)</option>
                        </select>
                        @error('currency')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Zona Horaria -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Zona Horaria <span class="text-red-500">*</span>
                        </label>
                        <select name="timezone"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="America/Lima" {{ old('timezone', 'America/Lima') === 'America/Lima' ? 'selected' : '' }}>Lima (UTC-5)</option>
                            <option value="America/Bogota" {{ old('timezone') === 'America/Bogota' ? 'selected' : '' }}>Bogotá (UTC-5)</option>
                            <option value="America/Mexico_City" {{ old('timezone') === 'America/Mexico_City' ? 'selected' : '' }}>México (UTC-6)</option>
                            <option value="America/Santiago" {{ old('timezone') === 'America/Santiago' ? 'selected' : '' }}>Santiago (UTC-4)</option>
                            <option value="America/Buenos_Aires" {{ old('timezone') === 'America/Buenos_Aires' ? 'selected' : '' }}>Buenos Aires (UTC-3)</option>
                        </select>
                        @error('timezone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Plan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Plan Inicial <span class="text-red-500">*</span>
                        </label>
                        <select name="plan_id"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('plan_id') border-red-500 @enderror">
                            <option value="">Selecciona un plan...</option>
                            @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                {{ $plan->name }} - {{ $plan->price_monthly > 0 ? 'S/ ' . number_format($plan->price_monthly, 2) : 'Gratis' }}
                            </option>
                            @endforeach
                        </select>
                        @error('plan_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Información sobre imágenes automáticas -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">🎨 Asignación Automática de Imágenes</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <p>Al crear la tienda, se asignarán automáticamente:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            <li><strong>Logo</strong>: Imagen predeterminada según el tipo de negocio</li>
                            <li><strong>Hero Image</strong>: Banner de portada según el rubro</li>
                            <li><strong>Placeholder de productos</strong>: Imagen para productos sin foto</li>
                        </ul>
                        <p class="mt-2">El vendedor podrá cambiarlas luego desde su panel de configuración.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-end space-x-4 pb-6">
            <a href="{{ route('admin.users.index') }}"
               class="px-6 py-3 bg-white border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition-colors shadow-sm hover:shadow-md flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Crear Usuario y Tienda
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Auto-generar slug desde el nombre de la tienda
document.querySelector('input[name="store_name"]').addEventListener('input', function(e) {
    const name = e.target.value;
    const slug = name
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '') // Remover acentos
        .replace(/[^a-z0-9\s-]/g, '') // Solo letras, números, espacios y guiones
        .replace(/\s+/g, '-') // Espacios a guiones
        .replace(/-+/g, '-') // Guiones múltiples a uno solo
        .replace(/^-|-$/g, ''); // Remover guiones al inicio/fin

    document.querySelector('input[name="slug"]').value = slug;
});
</script>
@endpush
@endsection
