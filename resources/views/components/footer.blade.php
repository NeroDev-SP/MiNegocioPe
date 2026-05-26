<footer class="bg-white border-t border-gray-100 pt-16 pb-8 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-16">

            <!-- 1. Enlaces rápidos -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-6 font-display">Enlaces rápidos</h3>
                <ul class="space-y-4">
                    <li><a href="#categorias"
                            class="text-gray-500 hover:text-indigo-600 transition-colors">Categorías</a></li>
                    <li><a href="#productos" class="text-gray-500 hover:text-indigo-600 transition-colors">Productos</a>
                    </li>
                    <li><a href="{{ route('login') }}" class="text-gray-500 hover:text-indigo-600 transition-colors">Mi
                            cuenta</a></li>
                </ul>
            </div>

            <!-- 2. Empresa -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-6 font-display">Empresa</h3>
                <ul class="space-y-4">
                    <li><a href="#" class="text-gray-500 hover:text-indigo-600 transition-colors">Sobre nosotros</a>
                    </li>
                    <li><a href="#" class="text-gray-500 hover:text-indigo-600 transition-colors">Términos y
                            condiciones</a></li>
                    <li><a href="#" class="text-gray-500 hover:text-indigo-600 transition-colors">Política de
                            privacidad</a></li>
                </ul>
            </div>

            <!-- 3. Síguenos (Redes Sociales dinámicas) -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-6 font-display">Síguenos</h3>
                <div class="flex gap-4">
                    @if(optional($store->settings)->facebook)
                        <a href="{{ $store->settings->facebook }}" target="_blank"
                            class="h-10 w-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-indigo-600 hover:text-white transition-all">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                    @endif

                    @if(optional($store->settings)->instagram)
                        <a href="{{ $store->settings->instagram }}" target="_blank"
                            class="h-10 w-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-pink-600 hover:text-white transition-all">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                    @endif

                    @if(optional($store->settings)->tiktok)
                        <a href="{{ $store->settings->tiktok }}" target="_blank"
                            class="h-10 w-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-black hover:text-white transition-all">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93v6.16c0 3.13-1.12 6.06-3.14 8.24-2.58 3-7.15 3.52-10.23.96-3.08-2.56-3.08-7.23 0-9.78 1.34-1.11 3.15-1.68 4.96-1.61v4.2c-1.3-.05-2.6.46-3.48 1.43-.88.97-.88 2.45 0 3.42.88.97 2.18 1.48 3.48 1.43 2.05-.08 3.63-1.85 3.62-3.89v-13.6c-1.02.09-2.03.2-3.05.34v-4.04c1.23-.23 2.52-.37 3.76-.36z" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bottom Bar: Copyright & Payments -->
        <div class="border-t border-gray-100 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500 order-2 md:order-1">
                &copy; {{ date('Y') }} {{ isset($store) ? $store->name : 'MiNegocioPe' }}. Todos los derechos
                reservados.
            </p>

            <div class="flex items-center gap-4 order-1 md:order-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Transferencias</span>
                <!-- Yape Badge -->
                <div class="h-8 px-3 rounded bg-purple-600 flex items-center justify-center">
                    <span class="text-white font-bold italic tracking-tighter text-sm">Yape</span>
                </div>
                <!-- Plin Badge -->
                <div class="h-8 px-3 rounded bg-cyan-400 flex items-center justify-center">
                    <span class="text-white font-bold italic tracking-tighter text-sm">plin</span>
                </div>
            </div>
        </div>
    </div>
</footer>