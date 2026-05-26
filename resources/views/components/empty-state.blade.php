@props(['title' => 'No hay datos', 'description' => 'Aún no hay información para mostrar.'])

<div class="text-center py-12 text-gray-500">
    <p class="text-lg font-semibold mb-2">{{ $title }}</p>
    <p class="text-sm">{{ $description }}</p>
    @if(isset($slot) && trim($slot))
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>

