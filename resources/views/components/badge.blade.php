@props(['type' => 'default', 'status' => null])

@php
// Si se pasa status, convertirlo a type para compatibilidad
if ($status !== null) {
    $statusLower = strtolower($status);
    $type = match($statusLower) {
        'active' => 'success',
        'past_due', 'pastdue' => 'warning',
        'suspended' => 'danger',
        'trial' => 'default',
        'cancelled', 'expired' => 'default',
        'owner' => 'success',
        'staff' => 'default',
        'paid' => 'success',
        'pending' => 'warning',
        'overdue' => 'danger',
        'failed' => 'danger',
        default => 'default',
    };
}

$classes = match ($type) {
    'success' => 'bg-green-100 text-green-700',
    'warning' => 'bg-yellow-100 text-yellow-700',
    'danger'  => 'bg-red-100 text-red-700',
    default   => 'bg-gray-100 text-gray-700',
};

// Texto a mostrar
$text = $status 
    ? ucfirst(str_replace(['_', '-'], ' ', $status))
    : $slot;
@endphp

<span class="px-2 py-1 rounded-full text-xs font-semibold {{ $classes }}">
    {{ $text }}
</span>
