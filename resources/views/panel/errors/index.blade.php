<x-panel-layout>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Centro de Errores Operativos</h1>
        <a href="{{ route('panel.dashboard') }}" class="text-indigo-600 hover:text-indigo-800">← Volver al Dashboard</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded shadow overflow-hidden">
        @if($errors->isEmpty())
            <div class="p-12 text-center">
                <div class="text-gray-400 mb-4">
                    <p class="text-4xl mb-2">✅</p>
                    <p class="text-lg font-semibold">No hay errores pendientes</p>
                    <p class="text-sm mt-2">Todo está funcionando correctamente</p>
                </div>
            </div>
        @else
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Boleta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($errors as $error)
                        <tr class="{{ $error['resolved'] ? 'bg-gray-50 opacity-60' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($error['type'] === 'sunat_rejected')
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">❌ SUNAT</span>
                                @elseif($error['type'] === 'delivery_failed')
                                    <span class="px-2 py-1 bg-orange-100 text-orange-800 rounded text-xs font-semibold">📨 Entrega</span>
                                @elseif($error['type'] === 'whatsapp_failed')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">📱 WhatsApp</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $error['title'] }}</div>
                                <div class="text-sm text-gray-500 mt-1">
                                    {{ $error['description'] }}
                                    @if(isset($error['error']))
                                        <div class="mt-1 text-xs text-red-600 font-mono">{{ $error['error'] }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if(isset($error['receipt']))
                                    <a href="{{ route('panel.orders.show', $error['receipt']->order_id) }}" class="text-indigo-600 hover:text-indigo-800 font-mono">
                                        #{{ $error['receipt']->formatted_number }}
                                    </a>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($error['created_at'])->format('d/m/Y H:i') }}
                                <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($error['created_at'])->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                @if(!$error['resolved'])
                                    @if($error['type'] !== 'sunat_rejected' && isset($error['receipt']))
                                        <form method="POST" action="{{ route('panel.errors.retry-delivery', $error['receipt']) }}" class="inline-block">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs"
                                                    onclick="return confirm('¿Reintentar entrega de esta boleta?')">
                                                🔄 Reintentar
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('panel.errors.resolve', ['type' => $error['type'], 'id' => $error['id']]) }}" class="inline-block">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 text-xs"
                                                onclick="return confirm('¿Marcar este error como resuelto?')">
                                            ✅ Resolver
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-green-600">✅ Resuelto</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-panel-layout>

