<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Personalizar Tienda') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('panel.store.settings.update') }}"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Logo -->
                        <div>
                            <x-input-label for="logo" :value="__('Logo de la Tienda')" />
                            @if($settings->logo)
                                <div class="mt-2 mb-4">
                                    <img src="{{ Storage::url($settings->logo) }}" alt="Logo actual"
                                        class="h-20 w-auto object-contain bg-gray-100 rounded">
                                </div>
                            @endif
                            <input id="logo" name="logo" type="file"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                                accept="image/*">
                            <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                        </div>

                        <!-- Hero Section -->
                        <div class="border-t pt-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Sección Hero (Banner Principal)</h3>

                            <!-- Toggle Hero -->
                            <div class="flex items-center mb-4">
                                <input id="show_hero" name="show_hero" type="checkbox" value="1" {{ $settings->show_hero ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded focus:ring-indigo-500">
                                <label for="show_hero" class="ms-2 text-sm font-medium text-gray-900">Mostrar Banner
                                    Principal</label>
                            </div>

                            <!-- Hero Image -->
                            <div class="mb-4">
                                <x-input-label for="hero_image" :value="__('Imagen de Fondo')" />
                                @if($settings->hero_image)
                                    <div class="mt-2 mb-4">
                                        <img src="{{ Storage::url($settings->hero_image) }}" alt="Hero actual"
                                            class="h-40 w-full object-cover rounded">
                                    </div>
                                @endif
                                <input id="hero_image" name="hero_image" type="file"
                                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                                    accept="image/*">
                            </div>

                            <!-- Hero Title -->
                            <div class="mb-4">
                                <x-input-label for="hero_title" :value="__('Título Principal')" />
                                <x-text-input id="hero_title" name="hero_title" type="text" class="mt-1 block w-full"
                                    :value="old('hero_title', $settings->hero_title)" />
                            </div>

                            <!-- Hero Subtitle -->
                            <div class="mb-4">
                                <x-input-label for="hero_subtitle" :value="__('Subtítulo')" />
                                <x-text-input id="hero_subtitle" name="hero_subtitle" type="text"
                                    class="mt-1 block w-full" :value="old('hero_subtitle', $settings->hero_subtitle)" />
                            </div>
                        </div>

                        <!-- Visibility Toggles -->
                        <div class="border-t pt-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Visibilidad de Secciones</h3>

                            <div class="flex items-center mb-4">
                                <input id="show_categories" name="show_categories" type="checkbox" value="1" {{ $settings->show_categories ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded focus:ring-indigo-500">
                                <label for="show_categories" class="ms-2 text-sm font-medium text-gray-900">Mostrar
                                    Categorías</label>
                            </div>

                            <div class="flex items-center mb-4">
                                <input id="show_products" name="show_products" type="checkbox" value="1" {{ $settings->show_products ? 'checked' : '' }}
                                    class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded focus:ring-indigo-500">
                                <label for="show_products" class="ms-2 text-sm font-medium text-gray-900">Mostrar
                                    Productos Destacados</label>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div class="border-t pt-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Redes Sociales</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="facebook" :value="__('Facebook URL')" />
                                    <x-text-input id="facebook" name="facebook" type="url" class="mt-1 block w-full"
                                        :value="old('facebook', $settings->facebook)"
                                        placeholder="https://facebook.com/..." />
                                </div>
                                <div>
                                    <x-input-label for="instagram" :value="__('Instagram URL')" />
                                    <x-text-input id="instagram" name="instagram" type="url" class="mt-1 block w-full"
                                        :value="old('instagram', $settings->instagram)"
                                        placeholder="https://instagram.com/..." />
                                </div>
                                <div>
                                    <x-input-label for="tiktok" :value="__('TikTok URL')" />
                                    <x-text-input id="tiktok" name="tiktok" type="url" class="mt-1 block w-full"
                                        :value="old('tiktok', $settings->tiktok)"
                                        placeholder="https://tiktok.com/..." />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 border-t pt-4">
                            <x-primary-button>{{ __('Guardar Cambios') }}</x-primary-button>
                            @if (session('status') === 'settings-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition
                                    x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">
                                    {{ __('Guardado.') }}</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>