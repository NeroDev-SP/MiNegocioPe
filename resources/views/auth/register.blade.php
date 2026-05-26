<x-guest-layout>
    <form x-data="{ loading: false }" @submit="loading = true" method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Business Type -->
        <div class="mt-4">
            <x-input-label for="business_type" :value="__('Rubro del Negocio')" />
            <select id="business_type" name="business_type"
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="general" {{ old('business_type') == 'general' ? 'selected' : '' }}>General</option>
                <option value="ropa" {{ old('business_type') == 'ropa' ? 'selected' : '' }}>Ropa</option>
                <option value="comida" {{ old('business_type') == 'comida' ? 'selected' : '' }}>Comida</option>
                <option value="servicios" {{ old('business_type') == 'servicios' ? 'selected' : '' }}>Servicios</option>
                <option value="tecnologia" {{ old('business_type') == 'tecnologia' ? 'selected' : '' }}>Tecnología
                </option>
            </select>
            <x-input-error :messages="$errors->get('business_type')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4" ::disabled="loading">
                <span x-show="!loading">{{ __('Register') }}</span>
                <span x-show="loading" style="display: none">{{ __('Procesando...') }}</span>
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>