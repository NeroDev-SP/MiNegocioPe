<x-panel-layout>
    <div class="mb-6">
        <a href="{{ route('panel.payments.index') }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">
            ← Volver a pagos
        </a>
        <h1 class="text-2xl font-bold">Pago <span class="font-mono">#{{ $payment->id }}</span></h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Información del Pago</h2>
            <p><strong>Pedido:</strong> #{{ $payment->order_id }}</p>
            <p><strong>Método:</strong> {{ $payment->paymentMethod->name ?? '-' }}</p>
            <p><strong>Monto:</strong> <span class="font-semibold text-lg">S/ {{ number_format($payment->amount, 2) }}</span></p>
            <p><strong>Estado:</strong> 
                <x-status-badge :status="$payment->status" type="payment" />
            </p>
            @if($payment->paid_at)
                <p class="mt-2"><strong>Pagado:</strong> {{ $payment->paid_at->format('d/m/Y H:i') }}</p>
            @endif
            <p class="mt-2"><strong>Fecha:</strong> {{ $payment->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Comprobantes de Pago</h2>
        @forelse($payment->proofs as $proof)
            <div class="border-b pb-4 mb-4 last:border-0 last:pb-0 last:mb-0">
                <p><strong>Estado:</strong> 
                    <x-status-badge :status="$proof->status" type="proof" />
                </p>
                @if($proof->reference)
                    <p><strong>Referencia:</strong> {{ $proof->reference }}</p>
                @endif
                @if($proof->file_path)
                    <p><strong>Archivo:</strong> {{ basename($proof->file_path) }}</p>
                    @if(str_ends_with(strtolower($proof->file_path), ['.jpg', '.jpeg', '.png', '.gif']))
                        <img src="{{ asset('storage/' . $proof->file_path) }}" alt="Comprobante" class="mt-2 max-w-md rounded">
                    @endif
                @endif
                <p><strong>Subido:</strong> {{ $proof->created_at->format('d/m/Y H:i') }}</p>

                @if($proof->status === 'pending' && auth()->user()->role === 'owner')
                    <div class="mt-4 space-x-2">
                        <button onclick="openConfirmModal('confirm-approve-{{ $proof->id }}', '{{ route('panel.payment-proofs.approve', $proof) }}')" 
                                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-medium">
                            Aprobar comprobante
                        </button>
                        <button onclick="openConfirmModal('confirm-reject-{{ $proof->id }}', '{{ route('panel.payment-proofs.reject', $proof) }}')" 
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-medium">
                            Rechazar comprobante
                        </button>
                    </div>

                    <x-confirm-modal 
                        id="confirm-approve-{{ $proof->id }}"
                        title="Aprobar comprobante"
                        message="¿Estás seguro de aprobar este comprobante? Esta acción no se puede deshacer y confirmará el pago."
                        confirmText="Sí, aprobar"
                        confirmColor="bg-green-600 hover:bg-green-700"
                    />

                    <x-confirm-modal 
                        id="confirm-reject-{{ $proof->id }}"
                        title="Rechazar comprobante"
                        message="¿Estás seguro de rechazar este comprobante? Esta acción no se puede deshacer y cancelará el pago."
                        confirmText="Sí, rechazar"
                        confirmColor="bg-red-600 hover:bg-red-700"
                    />
                @endif
            </div>
        @empty
            <p class="text-gray-500">No hay comprobantes registrados</p>
        @empty
            <p class="text-gray-500">No hay comprobantes registrados</p>
        @endforelse
    </div>
</x-panel-layout>

