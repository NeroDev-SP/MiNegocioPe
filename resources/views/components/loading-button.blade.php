@props(['loading' => 'loading'])

<button {{ $attributes->merge(['type' => 'submit', 'class' => 'relative w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-200 text-base font-bold text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 disabled:opacity-75 disabled:cursor-not-allowed transform hover:-translate-y-0.5 transition-all duration-200']) }}
    :disabled="{{ $loading }}">
    <!-- Contenido normal (oculto al cargar) -->
    <span x-show="!{{ $loading }}" class="flex items-center gap-2">
        {{ $slot }}
    </span>

    <!-- Spinner (visible al cargar) -->
    <span x-show="{{ $loading }}" style="display: none;" class="flex items-center gap-2">
        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
            </path>
        </svg>
        Procesando...
    </span>
</button>