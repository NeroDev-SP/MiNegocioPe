@props(['progress' => null])

@if($progress && !$progress['is_complete'])
    <x-card class="mb-6 border-indigo-200 bg-indigo-50">
        <div class="mb-4">
            <div class="flex justify-between items-center mb-2">
                <h3 class="font-semibold text-gray-800">Completa tu configuración inicial</h3>
                <span class="text-sm text-gray-600">{{ $progress['completed'] }}/{{ $progress['total'] }}</span>
            </div>
            
            <!-- Barra de progreso -->
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div 
                    class="bg-indigo-600 h-3 rounded-full transition-all duration-300"
                    style="width: {{ $progress['percentage'] }}%"
                ></div>
            </div>
            <p class="text-xs text-gray-500 mt-1">{{ $progress['percentage'] }}% completado</p>
        </div>

        <!-- Pasos -->
        <div class="space-y-2">
            @php
                $stepLabels = [
                    'complete_store_data' => ['label' => 'Completar datos de la tienda', 'route' => null, 'icon' => '🏪'],
                    'create_first_product' => ['label' => 'Crear primer producto', 'route' => null, 'icon' => '📦'],
                    'create_first_order' => ['label' => 'Crear primera orden', 'route' => 'panel.orders.index', 'icon' => '🧾'],
                    'approve_payment' => ['label' => 'Aprobar pago', 'route' => 'panel.payments.index', 'icon' => '✅'],
                    'issue_receipt' => ['label' => 'Emitir primera boleta', 'route' => 'panel.receipts.index', 'icon' => '📄'],
                    'send_receipt' => ['label' => 'Enviar boleta al cliente', 'route' => 'panel.receipts.index', 'icon' => '📧'],
                ];
            @endphp

            @foreach(\App\Services\Onboarding\OnboardingService::STEPS as $step)
                @php
                    $isCompleted = $progress['steps'][$step] ?? false;
                    $stepInfo = $stepLabels[$step] ?? ['label' => $step, 'route' => null, 'icon' => '✓'];
                    $isNext = $progress['next_step'] === $step;
                @endphp

                <div class="flex items-center space-x-3 p-2 rounded {{ $isCompleted ? 'bg-green-50' : ($isNext ? 'bg-yellow-50 border border-yellow-200' : 'bg-white') }}">
                    @if($isCompleted)
                        <span class="text-green-600 text-lg">✓</span>
                    @elseif($isNext)
                        <span class="text-yellow-600 text-lg animate-pulse">→</span>
                    @else
                        <span class="text-gray-400 text-lg">{{ $stepInfo['icon'] }}</span>
                    @endif
                    
                    <span class="flex-1 text-sm {{ $isCompleted ? 'text-gray-500 line-through' : ($isNext ? 'text-gray-800 font-semibold' : 'text-gray-700') }}">
                        {{ $stepInfo['label'] }}
                    </span>

                    @if(!$isCompleted && $stepInfo['route'])
                        <a href="{{ route($stepInfo['route']) }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium px-2 py-1 rounded hover:bg-indigo-100">
                            Ir →
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </x-card>
@endif
