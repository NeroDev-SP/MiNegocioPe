<x-panel-layout>
    <h1 class="text-2xl font-bold mb-6">Boletas</h1>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Número</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pedido</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($receipts as $receipt)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 font-mono">
                            {{ $receipt['formatted_number'] ?? 'B001-' . str_pad($receipt['number'], 6, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            #{{ $receipt['order_id'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            S/ {{ number_format($receipt['total'], 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($receipt['issued_at'])->format('d/m/Y') }}
                            <span class="text-xs text-gray-400">({{ \Carbon\Carbon::parse($receipt['issued_at'])->diffForHumans() }})</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            @php
                                $receiptModel = \App\Models\OrderReceipt::find($receipt['receipt_id']);
                                $deliveryMeta = $receiptModel->delivery_metadata ?? [];
                                $lastResults = $deliveryMeta['last_delivery_results'] ?? [];
                            @endphp

                            @if($receipt['pdf_exists'])
                                <a href="{{ route('panel.receipts.download', $receiptModel) }}" 
                                   class="inline-block px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-xs">
                                    📄 PDF
                                </a>
                            @endif

                            @if($lastResults['whatsapp_sent'] ?? false)
                                <span class="inline-block px-2 py-1 bg-green-100 text-green-800 rounded text-xs" title="Enviado por WhatsApp">✅ WhatsApp</span>
                            @endif

                            @if($lastResults['email_sent'] ?? false)
                                <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs" title="Enviado por Email">📧 Email</span>
                            @endif

                            @if(auth()->user()->role === 'owner' && $receiptModel)
                                <form method="POST" action="{{ route('panel.receipts.resend', $receiptModel) }}" class="inline-block">
                                    @csrf
                                    <button type="submit" 
                                            class="inline-block px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 text-xs"
                                            onclick="return confirm('¿Reenviar boleta al cliente?')">
                                        🔄 Reenviar
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center py-12">
                            <div class="text-gray-400">
                                <p class="text-lg mb-2">🧾</p>
                                <p class="text-sm">No hay boletas generadas aún</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-panel-layout>

