@extends('layouts.panel')

@section('content')

<h1 class="text-xl font-bold mb-4">Notificaciones</h1>

@if($notifications->isEmpty())
    <x-empty-state
        title="No hay notificaciones"
        description="Aquí verás el historial de notificaciones enviadas a tu tienda."
    />
@else
    <div class="space-y-3">
        @foreach($notifications as $notification)
            <x-card>
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-1">
                            @if($notification->channel === 'email')
                                <span class="text-blue-500">📧</span>
                            @elseif($notification->channel === 'whatsapp')
                                <span class="text-green-500">💬</span>
                            @endif
                            
                            <span class="font-semibold">
                                @php
                                    $labels = [
                                        'invoice_created' => 'Factura creada',
                                        'invoice_due' => 'Factura por vencer',
                                        'subscription_suspended' => 'Suscripción suspendida',
                                        'subscription_past_due' => 'Suscripción con pagos pendientes',
                                        'receipt_issued' => 'Boleta emitida',
                                        'sunat_rejected' => 'Boleta rechazada por SUNAT',
                                        'plan_limit_warning' => 'Límite del plan alcanzado',
                                        'sunat_pending' => 'Boletas SUNAT pendientes',
                                    ];
                                    echo $labels[$notification->notification_type] ?? $notification->notification_type;
                                @endphp
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-500">
                            {{ $notification->sent_at->format('d/m/Y H:i') }}
                        </p>

                        @if($notification->metadata)
                            <div class="mt-2 text-xs text-gray-600">
                                @if(isset($notification->metadata['amount']))
                                    <span>Monto: S/ {{ number_format($notification->metadata['amount'], 2) }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </x-card>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
@endif

@endsection

