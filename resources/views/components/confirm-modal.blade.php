@props(['id', 'title', 'message', 'confirmText' => 'Confirmar', 'cancelText' => 'Cancelar', 'confirmColor' => 'bg-red-600 hover:bg-red-700'])

<div id="{{ $id }}" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">{{ $title }}</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">{{ $message }}</p>
            </div>
            <div class="flex items-center px-4 py-3 space-x-3">
                <form method="POST" id="{{ $id }}-form" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full {{ $confirmColor }} text-white font-bold py-2 px-4 rounded">
                        {{ $confirmText }}
                    </button>
                </form>
                <button onclick="document.getElementById('{{ $id }}').classList.add('hidden')" 
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                    {{ $cancelText }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Función para abrir modal de confirmación
    function openConfirmModal(modalId, formAction) {
        const modal = document.getElementById(modalId);
        const form = document.getElementById(modalId + '-form');
        form.action = formAction;
        modal.classList.remove('hidden');
    }
</script>

