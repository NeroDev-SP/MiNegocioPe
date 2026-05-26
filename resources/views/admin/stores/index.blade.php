@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Gestión de Tiendas</h1>
            <p class="text-gray-500 text-sm mt-1">Controla el acceso, planes y activación de los comercios.</p>
        </div>
    </div>

    <!-- Stores Table -->
    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100" x-data="{ editingStore: null, openModal: false, toggleModal(store) { this.editingStore = store; this.openModal = true; } }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase font-medium text-gray-400">
                    <tr>
                        <th class="px-6 py-4">Tienda</th>
                        <th class="px-6 py-4">Plan</th>
                        <th class="px-6 py-4">Dueño</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Creada</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($stores as $store)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $store->name }}</p>
                                    <p class="text-xs text-gray-400">/{{ $store->slug }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $planName = $store->subscription && $store->subscription->plan ? $store->subscription->plan->name : 'N/A';
                                    $planColor = match(strtolower($planName)) {
                                        'free' => 'bg-gray-100 text-gray-700',
                                        'pro' => 'bg-blue-100 text-blue-700',
                                        'premium' => 'bg-purple-100 text-purple-700',
                                        default => 'bg-gray-100 text-gray-600'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $planColor }}">
                                    {{ $planName }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $owner = $store->users->first();
                                @endphp
                                @if($owner)
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs">
                                            {{ substr($owner->name, 0, 1) }}
                                        </div>
                                        <span class="truncate max-w-[150px]">{{ $owner->name }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 italic">Sin dueño</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($store->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Activa
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Bloqueada
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-400">
                                {{ $store->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end gap-2 items-center">
                                <!-- Change Plan Button -->
                                <button type="button" 
                                    @click="toggleModal({{ $store }})"
                                    class="text-indigo-600 hover:text-indigo-900 font-medium text-xs transition-colors">
                                    Plan
                                </button>
                                
                                <span class="text-gray-300">|</span>

                                <form action="{{ route('admin.stores.toggle', $store) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    @if($store->is_active)
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-xs transition-colors"
                                                onclick="return confirm('¿Estás seguro de BLOQUEAR esta tienda? Quedará inaccesible para el público.')">
                                            Bloquear
                                        </button>
                                    @else
                                        <button type="submit" class="text-green-600 hover:text-green-800 font-medium text-xs transition-colors">
                                            Activar
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($stores->count() === 0)
            <div class="p-8 text-center text-gray-400 text-sm">
                No hay tiendas registradas aún.
            </div>
        @endif

        <!-- Plan Modal -->
        <div x-show="openModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="openModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="openModal = false"></div>
        
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
                <div x-show="openModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Cambiar Plan
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 mb-4">
                                        Selecciona el nuevo plan para la tienda <span x-text="editingStore ? editingStore.name : ''" class="font-semibold text-gray-700"></span>.
                                    </p>
                                    
                                    <form :action="editingStore ? '{{ url('/admin/stores') }}/' + editingStore.slug + '/plan' : '#'" method="POST" id="planForm">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-4">
                                            <label for="plan_id" class="block text-sm font-medium text-gray-700">Nuevo Plan</label>
                                            <select id="plan_id" name="plan_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                                @foreach($plans as $plan)
                                                    <option value="{{ $plan->id }}">
                                                        {{ $plan->name }} ({{ $plan->price > 0 ? 'S/ ' . $plan->price : 'Free' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse -mx-6 -mb-6">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm" onclick="return confirm('¿Confirmar cambio de plan? Esto cerrará la suscripción actual.')">
                                                Actualizar Plan
                                            </button>
                                            <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="openModal = false">
                                                Cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection