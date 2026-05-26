@extends('layouts.panel')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Sección "Sobre Nosotros"</h1>
            <p class="text-sm text-gray-500 mt-1">Configura la página que cuenta la historia de tu negocio.</p>
        </div>
    </div>

    <!-- Layout Dividido para Pantallas Grandes -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8" x-data="aboutEditor()">
        
        <!-- Formulario (Izquierda) -->
        <div class="lg:col-span-5 bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden flex flex-col h-[calc(100vh-12rem)]">
            <div class="p-4 border-b border-gray-200 bg-gray-50">
                <h2 class="font-semibold text-gray-700">Contenido de la Página</h2>
            </div>
            
            <form action="{{ route('panel.store.about.update') }}" method="POST" enctype="multipart/form-data" class="flex-1 overflow-y-auto p-6 space-y-5" id="aboutForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="action" x-model="action">

                <!-- Nombre (Readonly) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre del negocio</label>
                    <input type="text" value="{{ $store->name }}" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm p-2 text-gray-500 cursor-not-allowed">
                </div>

                <!-- Historia -->
                <div>
                    <label for="story" class="block text-sm font-medium text-gray-700">¿Cómo nació tu negocio? (Historia)</label>
                    <textarea name="story" id="story" rows="3" x-model="form.story" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" placeholder="Ej: Mi negocio nace sobre la necesidad de..."></textarea>
                </div>

                <!-- Descripción adicional -->
                <div>
                    <label for="business_description" class="block text-sm font-medium text-gray-700">Descripción adicional (Opcional)</label>
                    <textarea name="business_description" id="business_description" rows="2" x-model="form.business_description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" placeholder="Más detalles sobre tu negocio"></textarea>
                </div>

                <!-- Misión y Visión -->
                <div class="grid grid-cols-1 gap-5">
                    <div>
                        <label for="mission" class="block text-sm font-medium text-gray-700">Misión</label>
                        <textarea name="mission" id="mission" rows="3" x-model="form.mission" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" placeholder="¿Cuál es la misión de tu negocio?"></textarea>
                    </div>
                    <div>
                        <label for="vision" class="block text-sm font-medium text-gray-700">Visión</label>
                        <textarea name="vision" id="vision" rows="3" x-model="form.vision" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" placeholder="¿Dónde ves a tu negocio en el futuro?"></textarea>
                    </div>
                </div>

                <!-- Imagen Principal -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Imagen Principal (Hero)</label>
                    <div class="mt-2 flex items-center space-x-6">
                        <div class="flex-shrink-0" x-show="previewImage || '{{ $about->hero_image ? Storage::url($about->hero_image) : '' }}'">
                            <img class="h-16 w-16 object-cover rounded-md border border-gray-200" :src="previewImage || '{{ $about->hero_image ? Storage::url($about->hero_image) : '' }}'" alt="Foto actual">
                        </div>
                        <div class="flex-1">
                            <input type="file" name="hero_image" @change="handleImageUpload" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                        </div>
                    </div>
                </div>

                <!-- Plantilla Visual (Placeholder futuro) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Plantilla Visual</label>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="border-2 border-indigo-500 rounded-lg p-2 bg-indigo-50 cursor-pointer relative overflow-hidden">
                            <div class="absolute top-0 right-0 bg-indigo-500 text-white text-[10px] px-2 py-1 rounded-bl-lg font-bold">Activa</div>
                            <div class="w-full h-16 bg-blue-600 rounded mb-1 flex">
                                <div class="w-1/2 p-1"><div class="w-full h-2 bg-white/20 rounded"></div></div>
                                <div class="w-1/2 p-1"><div class="w-full h-full bg-white/40 rounded"></div></div>
                            </div>
                            <p class="text-xs text-center font-medium text-indigo-700">Plantilla Moderna</p>
                        </div>
                        <!-- Futuras plantillas -->
                        <div class="border border-gray-200 rounded-lg p-2 bg-gray-50 opacity-60 cursor-not-allowed">
                            <div class="w-full h-16 bg-gray-200 rounded mb-1"></div>
                            <p class="text-xs text-center font-medium text-gray-500">Próximamente</p>
                        </div>
                    </div>
                </div>
            </form>

            <div class="p-4 border-t border-gray-200 bg-gray-50 flex gap-3">
                <button type="button" @click="submitForm('draft')" class="flex-1 bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 font-medium transition-colors">
                    Guardar Borrador
                </button>
                <button type="button" @click="submitForm('publish')" class="flex-1 bg-indigo-600 border border-transparent text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 font-medium transition-colors">
                    Publicar
                </button>
            </div>
        </div>

        <!-- Preview (Derecha) -->
        <div class="lg:col-span-7 bg-gray-100 rounded-lg border border-gray-300 overflow-hidden flex flex-col h-[calc(100vh-12rem)] relative">
            <div class="bg-gray-200 border-b border-gray-300 p-2 flex items-center justify-between shrink-0">
                <div class="flex space-x-2 pl-2">
                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                </div>
                <div class="text-xs font-medium text-gray-500 uppercase tracking-widest">Vista Previa en Vivo</div>
                <div class="w-12"></div>
            </div>
            
            <div class="flex-1 overflow-y-auto bg-white">
                <!-- PREVIEW EXACTO DE LA PLANTILLA -->
                <div class="w-full min-h-full bg-[#3B41E3] relative overflow-hidden flex flex-col md:flex-row">
                    <!-- Formas decorativas abstractas -->
                    <div class="absolute top-0 right-[40%] w-[40%] h-[120%] bg-[#5C6DFF] transform -skew-x-12 origin-top-left hidden md:block rounded-bl-[100px]"></div>
                    <div class="absolute bottom-0 right-0 w-[50%] h-[100%] bg-[#D0F8C5] transform -skew-x-12 origin-bottom-right hidden md:block rounded-tl-[100px]"></div>

                    <!-- Contenido Izquierdo -->
                    <div class="w-full md:w-1/2 p-8 md:p-12 z-10 flex flex-col justify-center">
                        <div class="flex items-center gap-2 mb-8 text-white">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
                            <span class="font-bold tracking-widest text-sm uppercase">{{ $store->name }}</span>
                        </div>

                        <h2 class="text-3xl md:text-5xl font-bold text-white mb-10 leading-tight" x-text="form.story || 'Escribe tu historia aquí para ver cómo luce...' "></h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                            <div>
                                <h3 class="text-white font-bold mb-2 ml-2">Misión</h3>
                                <div class="bg-white rounded-2xl p-6 h-32 md:h-48 shadow-lg">
                                    <p class="text-gray-700 text-sm" x-text="form.mission || 'Escribe la misión de tu negocio...'"></p>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-white font-bold mb-2 ml-2">Visión</h3>
                                <div class="bg-white rounded-2xl p-6 h-32 md:h-48 shadow-lg">
                                    <p class="text-gray-700 text-sm" x-text="form.vision || 'Escribe la visión de tu negocio...'"></p>
                                </div>
                            </div>
                        </div>

                        <div class="text-white mt-auto">
                            <h4 class="font-bold mb-2">contactos:</h4>
                            <div class="text-sm space-y-1 pl-4 font-medium">
                                @if($store->phone) <p>tel: {{ $store->phone }}</p> @endif
                                @if($store->address) <p>dirección: {{ $store->address }}</p> @endif
                                @if($store->facebook_url) <p>FB: {{ $store->name }}</p> @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contenido Derecho (Imagen) -->
                    <div class="w-full md:w-1/2 h-64 md:h-auto relative z-10 flex items-center justify-center p-8 bg-[#D0F8C5] md:bg-transparent">
                        <!-- Pseudo-background para mobile que simula la forma verde -->
                        <template x-if="previewImage || '{{ $about->hero_image }}'">
                            <img :src="previewImage || '{{ $about->hero_image ? Storage::url($about->hero_image) : '' }}'" class="max-w-full max-h-full object-contain drop-shadow-2xl z-20" alt="Hero">
                        </template>
                        <template x-if="!previewImage && !'{{ $about->hero_image }}'">
                            <div class="w-64 h-64 bg-white/30 border-4 border-dashed border-white/50 rounded-xl flex items-center justify-center text-white/70 font-bold text-center p-4">
                                Sube una imagen para verla aquí
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            
            <!-- Etiqueta de estado -->
            @if($about->is_published)
                <div class="absolute top-12 right-4 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md animate-pulse">
                    PÚBLICO
                </div>
            @else
                <div class="absolute top-12 right-4 bg-yellow-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                    BORRADOR
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function aboutEditor() {
        return {
            form: {
                story: @json($about->story ?? ''),
                business_description: @json($about->business_description ?? ''),
                mission: @json($about->mission ?? ''),
                vision: @json($about->vision ?? ''),
            },
            previewImage: null,
            action: 'draft',
            
            handleImageUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    this.previewImage = URL.createObjectURL(file);
                }
            },
            
            submitForm(actionType) {
                this.action = actionType;
                
                // Pequeño timeout para asegurar que el x-model sincronice el input hidden
                setTimeout(() => {
                    document.getElementById('aboutForm').submit();
                }, 50);
            }
        }
    }
</script>
@endpush
