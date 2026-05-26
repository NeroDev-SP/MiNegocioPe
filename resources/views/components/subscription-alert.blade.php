@props(['status' => null])

@if($status === 'past_due')
    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg mb-4">
        <div class="flex items-center">
            <span class="text-xl mr-2">⚠️</span>
            <div>
                <p class="font-semibold">Suscripción con pagos pendientes</p>
                <p class="text-sm">Algunas funciones están limitadas. Regulariza el pago para continuar normalmente.</p>
            </div>
        </div>
    </div>
@endif

@if($status === 'suspended')
    <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg mb-4">
        <div class="flex items-center">
            <span class="text-xl mr-2">🚫</span>
            <div>
                <p class="font-semibold">Suscripción suspendida</p>
                <p class="text-sm">Tu suscripción está suspendida. Regulariza el pago para continuar usando el sistema.</p>
            </div>
        </div>
    </div>
@endif

