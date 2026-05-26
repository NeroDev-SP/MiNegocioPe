@extends('layouts.store')

@section('title', 'Sobre Nosotros - ' . $store->name)

@section('content')
<div class="w-full min-h-[calc(100vh-6.5rem)] bg-[#3B41E3] relative overflow-hidden flex flex-col md:flex-row font-sans">
    
    <!-- Formas decorativas abstractas -->
    <div class="absolute top-0 right-[40%] w-[40%] h-[120%] bg-[#5C6DFF] transform -skew-x-12 origin-top-left hidden md:block rounded-bl-[100px] z-0"></div>
    <div class="absolute bottom-0 right-0 w-[50%] h-[100%] bg-[#D0F8C5] transform -skew-x-12 origin-bottom-right hidden md:block rounded-tl-[100px] z-0"></div>

    <!-- Contenido Izquierdo -->
    <div class="w-full md:w-1/2 p-8 md:p-16 lg:p-24 z-10 flex flex-col justify-center">
        <!-- Logo / Marca -->
        <div class="flex items-center gap-3 mb-10 text-white">
            @if($store->hasLogo())
                <img src="{{ $store->getLogoImageUrl() }}" alt="{{ $store->name }}" class="h-8 w-8 rounded-full object-cover shadow-sm bg-white">
            @else
                <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
            @endif
            <span class="font-bold tracking-widest text-sm uppercase">{{ $store->name }}</span>
        </div>

        <!-- Historia / Descripción Principal -->
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-12 leading-tight">
            {{ $about->story ?: 'Bienvenido a nuestra tienda.' }}
        </h1>

        <!-- Misión y Visión (Solo si existen) -->
        @if($about->mission || $about->vision)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 mb-16">
            @if($about->mission)
            <div>
                <h3 class="text-white font-bold text-lg mb-3 ml-2">Misión</h3>
                <div class="bg-white rounded-3xl p-6 lg:p-8 h-40 md:h-56 shadow-xl flex items-center justify-center text-center">
                    <p class="text-gray-800 text-sm md:text-base leading-relaxed font-medium">
                        {{ $about->mission }}
                    </p>
                </div>
            </div>
            @endif
            
            @if($about->vision)
            <div>
                <h3 class="text-white font-bold text-lg mb-3 ml-2">Visión</h3>
                <div class="bg-white rounded-3xl p-6 lg:p-8 h-40 md:h-56 shadow-xl flex items-center justify-center text-center">
                    <p class="text-gray-800 text-sm md:text-base leading-relaxed font-medium">
                        {{ $about->vision }}
                    </p>
                </div>
            </div>
            @endif
        </div>
        @endif

        @if($about->business_description)
        <div class="mb-12">
            <p class="text-white/90 text-lg leading-relaxed">{{ $about->business_description }}</p>
        </div>
        @endif

        <!-- Contactos -->
        <div class="text-white mt-auto pt-8 border-t border-white/20">
            <h4 class="font-bold mb-3 text-lg">Contactos:</h4>
            <div class="text-base space-y-2 pl-4 font-medium flex flex-col md:flex-row md:space-y-0 md:space-x-8">
                @if($store->phone || $store->whatsapp) 
                    <p class="flex items-center gap-2">
                        <svg class="w-5 h-5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $store->whatsapp ?: $store->phone }}
                    </p> 
                @endif
                
                @if($store->address) 
                    <p class="flex items-center gap-2">
                        <svg class="w-5 h-5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $store->address }}
                    </p> 
                @endif
                
                @if($store->facebook_url || $store->instagram_url) 
                    <p class="flex items-center gap-2">
                        <svg class="w-5 h-5 opacity-80" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/></svg>
                        Síguenos en Redes
                    </p> 
                @endif
            </div>
        </div>
    </div>

    <!-- Contenido Derecho (Imagen Hero) -->
    @if($about->hero_image)
    <div class="w-full md:w-1/2 h-[50vh] md:h-auto relative z-10 flex items-center justify-center p-8 bg-[#D0F8C5] md:bg-transparent">
        <img src="{{ Storage::url($about->hero_image) }}" class="max-w-full max-h-full object-contain drop-shadow-2xl z-20 hover:scale-105 transition-transform duration-500" alt="{{ $store->name }}">
    </div>
    @else
    <div class="w-full md:w-1/2 h-48 md:h-auto relative z-10 hidden md:flex items-center justify-center p-8 bg-[#D0F8C5] md:bg-transparent">
        <div class="w-64 h-64 bg-white/20 border-4 border-dashed border-white/40 rounded-full flex items-center justify-center">
            <svg class="w-24 h-24 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
    </div>
    @endif
</div>
@endsection
