@extends('layouts.store')

@section('content')
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900">Términos y Condiciones</h1>
                    <p class="mt-1 text-sm text-gray-500">Última actualización: {{ date('d/m/Y') }}</p>
                </div>
                <div class="px-4 py-5 sm:p-8 prose prose-indigo max-w-none text-gray-700">

                    <p>Bienvenido a la tienda virtual de <strong>{{ $store->name }}</strong>. Al realizar una compra con
                        nosotros, aceptas los siguientes términos:</p>

                    <h3>1. Sobre la Tienda</h3>
                    <p>Somos una tienda virtual dedicada a la venta de productos al por menor. Operamos bajo la legislación
                        peruana vigente.</p>

                    <h3>2. Proceso de Compra</h3>
                    <p>Nuestra plataforma permite seleccionar productos y generar un pedido. La confirmación definitiva de
                        la compra se realiza una vez verificado el pago correspondiente.</p>
                    <ul>
                        <li>Los pedidos generados tienen una validez de 24 horas para realizar el pago.</li>
                        <li>Nos reservamos el derecho de cancelar pedidos que no hayan sido pagados en el plazo establecido.
                        </li>
                    </ul>

                    <h3>3. Métodos de Pago</h3>
                    <p>Aceptamos pagos a través de aplicativos móviles (Yape/Plin) y transferencias bancarias directas. Los
                        detalles de la cuenta se mostrarán al finalizar el pedido y deben ser coordinados vía WhatsApp.</p>

                    <h3>4. Envíos y Entregas</h3>
                    <p>Realizamos envíos a nivel nacional. Los costos de envío son asumidos por el cliente y coordinados vía
                        WhatsApp según el destino.</p>
                    <ul>
                        <li><strong>Lima:</strong> Plazo estimado de 1 a 3 días hábiles.</li>
                        <li><strong>Provincia:</strong> Plazo estimado de 3 a 7 días hábiles (según agencia).</li>
                    </ul>

                    <h3>5. Cambios y Devoluciones</h3>
                    <p>Se aceptan cambios dentro de los 7 días posteriores a la recepción del producto, siempre y cuando:
                    </p>
                    <ul>
                        <li>El producto esté nuevo, sin uso y con sus etiquetas originales.</li>
                        <li>Se presente el comprobante de compra o número de pedido.</li>
                    </ul>
                    <p>No se aceptan devoluciones de dinero, salvo fallas de fábrica comprobadas.</p>

                    <h3>6. Atención al Cliente</h3>
                    <p>Cualquier duda, reclamo o consulta será atendida a través de nuestro canal oficial de WhatsApp.</p>

                </div>
            </div>
        </div>
    </div>
@endsection