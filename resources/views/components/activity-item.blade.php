@props(['activity', 'compact' => false])

@php
    // Mapeo de acciones a labels y categorías
    $actionLabels = [
        // Facturación
        'subscription_invoice_created' => ['label' => 'Factura creada', 'icon' => '💰', 'type' => 'info'],
        'subscription_invoice_paid' => ['label' => 'Factura pagada', 'icon' => '✅', 'type' => 'success'],
        'invoice_created' => ['label' => 'Factura creada', 'icon' => '💰', 'type' => 'info'],
        'invoice_paid' => ['label' => 'Factura pagada', 'icon' => '✅', 'type' => 'success'],
        
        // Boletas
        'receipt_created' => ['label' => 'Boleta creada', 'icon' => '📄', 'type' => 'info'],
        'receipt_issued' => ['label' => 'Boleta emitida', 'icon' => '📄', 'type' => 'success'],
        'receipt_delivered' => ['label' => 'Boleta enviada', 'icon' => '📧', 'type' => 'success'],
        'sunat_receipt_sent' => ['label' => 'Enviado a SUNAT', 'icon' => '📤', 'type' => 'info'],
        'sunat_receipt_accepted' => ['label' => 'Aceptado por SUNAT', 'icon' => '✅', 'type' => 'success'],
        'sunat_receipt_rejected' => ['label' => 'Rechazado por SUNAT', 'icon' => '❌', 'type' => 'danger'],
        
        // Suscripción
        'subscription_created' => ['label' => 'Suscripción creada', 'icon' => '🎉', 'type' => 'success'],
        'subscription_upgraded' => ['label' => 'Plan actualizado', 'icon' => '⬆️', 'type' => 'success'],
        'subscription_downgrade_scheduled' => ['label' => 'Downgrade programado', 'icon' => '📅', 'type' => 'warning'],
        'subscription_downgrade_applied' => ['label' => 'Downgrade aplicado', 'icon' => '⬇️', 'type' => 'warning'],
        'subscription_past_due' => ['label' => 'Suscripción con pagos pendientes', 'icon' => '⚠️', 'type' => 'warning'],
        'subscription_suspended' => ['label' => 'Suscripción suspendida', 'icon' => '🚫', 'type' => 'danger'],
        'subscription_reactivated' => ['label' => 'Suscripción reactivada', 'icon' => '✅', 'type' => 'success'],
        
        // Seguridad
        'plan_limit_exceeded' => ['label' => 'Límite del plan excedido', 'icon' => '⚠️', 'type' => 'warning'],
        'rate_limit_exceeded' => ['label' => 'Límite de operaciones excedido', 'icon' => '⏱️', 'type' => 'warning'],
    ];

    $actionInfo = $actionLabels[$activity->action] ?? [
        'label' => ucfirst(str_replace('_', ' ', $activity->action)),
        'icon' => '📋',
        'type' => 'default'
    ];

    // Construir descripción humana
    $description = $actionInfo['label'];
    
    // Agregar información del subject si está disponible
    if ($activity->subject_type && $activity->subject_id) {
        try {
            $subjectClass = $activity->subject_type;
            if (class_exists($subjectClass)) {
                $subject = $subjectClass::find($activity->subject_id);
                if ($subject) {
                    if ($subjectClass === \App\Models\SubscriptionInvoice::class) {
                        $description .= ' - Factura #' . $subject->id;
                        if (isset($subject->period_label)) {
                            $description .= ' (' . $subject->period_label . ')';
                        }
                    } elseif ($subjectClass === \App\Models\OrderReceipt::class) {
                        $description .= ' - Boleta ' . $subject->formatted_number;
                    } elseif ($subjectClass === \App\Models\Order::class) {
                        $description .= ' - Orden #' . $subject->id;
                    } elseif ($subjectClass === \App\Models\Payment::class) {
                        $description .= ' - Pago #' . $subject->id;
                    }
                }
            }
        } catch (\Exception $e) {
            // Si falla, continuar sin información del subject
        }
    }

    // Agregar metadata si está disponible
    if ($activity->metadata && is_array($activity->metadata)) {
        if (isset($activity->metadata['amount'])) {
            $description .= ' - S/ ' . number_format($activity->metadata['amount'], 2);
        }
    }
@endphp

@if($compact)
    <!-- Desktop: fila compacta -->
    <div class="p-4 flex items-center space-x-4 hover:bg-gray-50">
        <div class="text-2xl">{{ $actionInfo['icon'] }}</div>
        
        <div class="flex-1">
            <div class="flex items-center space-x-2 mb-1">
                <span class="font-medium text-gray-800">{{ $description }}</span>
                <x-badge :type="$actionInfo['type']" />
            </div>
            <div class="text-sm text-gray-500">
                {{ $activity->created_at->format('d/m/Y H:i:s') }}
                @if($activity->user)
                    · Por {{ $activity->user->name }}
                @endif
            </div>
        </div>
    </div>
@else
    <!-- Mobile: card completa -->
    <x-card>
        <div class="flex items-start space-x-3">
            <div class="text-2xl">{{ $actionInfo['icon'] }}</div>
            
            <div class="flex-1">
                <div class="flex items-center space-x-2 mb-2">
                    <span class="font-semibold text-gray-800">{{ $description }}</span>
                    <x-badge :type="$actionInfo['type']" />
                </div>
                
                <div class="text-sm text-gray-500">
                    <div>{{ $activity->created_at->format('d/m/Y H:i') }}</div>
                    @if($activity->user)
                        <div>Por: {{ $activity->user->name }}</div>
                    @endif
                </div>
            </div>
        </div>
    </x-card>
@endif

