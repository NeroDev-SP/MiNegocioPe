@props(['status', 'type' => 'default'])

@php
    // Mapeo de estados por tipo
    $statusMap = [
        'order' => [
            'pending' => ['bg-yellow-100', 'text-yellow-800', 'Pendiente'],
            'paid' => ['bg-green-100', 'text-green-800', 'Pagado'],
            'cancelled' => ['bg-red-100', 'text-red-800', 'Cancelado'],
            'refunded' => ['bg-orange-100', 'text-orange-800', 'Reembolsado'],
        ],
        'payment' => [
            'pending' => ['bg-orange-100', 'text-orange-800', 'Pendiente'],
            'paid' => ['bg-green-100', 'text-green-800', 'Pagado'],
            'failed' => ['bg-red-100', 'text-red-800', 'Fallido'],
            'refunded' => ['bg-orange-100', 'text-orange-800', 'Reembolsado'],
        ],
        'proof' => [
            'pending' => ['bg-orange-100', 'text-orange-800', 'Pendiente'],
            'approved' => ['bg-green-100', 'text-green-800', 'Aprobado'],
            'rejected' => ['bg-red-100', 'text-red-800', 'Rechazado'],
        ],
        'default' => [
            'pending' => ['bg-gray-100', 'text-gray-800', 'Pendiente'],
            'paid' => ['bg-green-100', 'text-green-800', 'Pagado'],
            'active' => ['bg-green-100', 'text-green-800', 'Activo'],
            'inactive' => ['bg-gray-100', 'text-gray-800', 'Inactivo'],
        ],
    ];

    // Obtener el valor del status (puede ser enum o string)
    $statusValue = is_object($status) && method_exists($status, 'value') ? $status->value : $status;
    $statusValue = strtolower($statusValue);

    // Seleccionar el mapa correcto
    $map = $statusMap[$type] ?? $statusMap['default'];
    $config = $map[$statusValue] ?? ['bg-gray-100', 'text-gray-800', ucfirst($statusValue)];
    
    [$bgColor, $textColor, $label] = $config;
@endphp

<span class="px-2 py-1 text-xs font-semibold rounded-full {{ $bgColor }} {{ $textColor }}">
    {{ $label }}
</span>

