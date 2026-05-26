@props(['type' => 'success', 'message' => ''])

<div
    x-data="{ show: true }"
    x-show="show"
    x-init="setTimeout(() => show = false, 4000)"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-2"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed top-4 right-4 z-50 max-w-sm w-full"
>
    <div class="px-4 py-3 rounded-lg shadow-lg text-white
        {{ $type === 'success' ? 'bg-green-600' : '' }}
        {{ $type === 'error' ? 'bg-red-600' : '' }}
        {{ $type === 'warning' ? 'bg-yellow-500 text-black' : '' }}
    ">
        {{ $message }}
    </div>
</div>
