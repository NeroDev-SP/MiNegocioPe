@props(['title' => null, 'value' => null])

<div class="bg-white rounded-xl p-4 shadow">
    @if($title)
        <p class="text-sm text-gray-500 mb-2">{{ $title }}</p>
    @endif
    <div>
        @if($value !== null)
            <p class="text-2xl font-bold">{{ $value }}</p>
        @else
            {{ $slot }}
        @endif
    </div>
</div>
