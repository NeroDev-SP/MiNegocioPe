<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket de Pedido {{ $order->getFormattedOrderNumber() }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }

        .ticket-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        .store-logo {
            max-width: 120px;
            max-height: 60px;
            margin-bottom: 8px;
        }

        .store-name {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }

        .ticket-title {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin: 10px 0;
        }

        .order-number {
            font-size: 14px;
            color: #059669;
            font-weight: bold;
        }

        .date-time {
            font-size: 11px;
            color: #6b7280;
            margin-top: 5px;
        }

        .section {
            margin: 15px 0;
            padding: 10px 0;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .section-title::before {
            content: '';
            display: inline-block;
            width: 16px;
            height: 16px;
            margin-right: 6px;
            border-radius: 50%;
            background: #e5e7eb;
        }

        .section-title.customer::before {
            background: #3b82f6;
        }

        .section-title.delivery::before {
            background: #10b981;
        }

        .section-title.products::before {
            background: #f59e0b;
        }

        .section-title.totals::before {
            background: #ef4444;
        }

        .customer-info,
        .delivery-info {
            background: #f9fafb;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .info-row {
            margin: 4px 0;
        }

        .info-label {
            font-weight: bold;
            color: #374151;
            width: 80px;
            display: inline-block;
        }

        .info-value {
            color: #1f2937;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        .products-table th {
            background: #f3f4f6;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            border: 1px solid #d1d5db;
        }

        .products-table td {
            padding: 10px 8px;
            border: 1px solid #e5e7eb;
            font-size: 11px;
        }

        .products-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .product-name {
            font-weight: bold;
            color: #1f2937;
        }

        .product-price,
        .product-total {
            text-align: right;
            font-family: 'Courier New', monospace;
        }

        .product-qty {
            text-align: center;
            font-weight: bold;
        }

        .totals-section {
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
            padding: 3px 0;
        }

        .totals-row.final {
            border-top: 2px solid #374151;
            font-size: 14px;
            font-weight: bold;
            color: #1f2937;
            margin-top: 10px;
            padding-top: 8px;
        }

        .total-label {
            font-weight: bold;
        }

        .total-value {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }

        .disclaimer {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 6px;
            padding: 12px;
            margin: 20px 0;
            text-align: center;
        }

        .disclaimer-title {
            font-weight: bold;
            color: #92400e;
            margin-bottom: 5px;
        }

        .disclaimer-text {
            color: #92400e;
            font-size: 11px;
            line-height: 1.3;
        }

        .contact-info {
            background: #eff6ff;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
            text-align: center;
        }

        .contact-row {
            margin: 3px 0;
            font-size: 11px;
        }

        .contact-label {
            font-weight: bold;
            color: #1e40af;
        }

        .contact-value {
            color: #1f2937;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            color: #6b7280;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            background: #fbbf24;
            color: #92400e;
        }
    </style>
</head>

<body>
    <div class="ticket-container">
        <!-- Header -->
        <div class="header">
            @if($store->logo_image)
                <img src="{{ $store->getLogoImageUrl() }}" alt="{{ $store->name }}" class="store-logo">
            @endif
            <div class="store-name">{{ $store->name }}</div>
            <div class="ticket-title">📋 TICKET DE PEDIDO</div>
            <div class="order-number">{{ $order->getFormattedOrderNumber() }}</div>
            <div class="date-time">📅 {{ $generated_at->format('d/m/Y - H:i') }}h</div>
            <div style="margin-top: 8px;">
                <span class="status-badge">{{ strtoupper($order->status->value) }}</span>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="section">
            <div class="section-title customer">👤 INFORMACIÓN DEL CLIENTE</div>
            <div class="customer-info">
                <div class="info-row">
                    <span class="info-label">Nombre:</span>
                    <span class="info-value">{{ $order->customer_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Teléfono:</span>
                    <span class="info-value">{{ $order->customer_phone }}</span>
                </div>
                @if($order->customer_email)
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ $order->customer_email }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Delivery Information -->
        <div class="section">
            <div class="section-title delivery">📦 INFORMACIÓN DE ENTREGA</div>
            <div class="delivery-info">
                @if($order->document_type === 'delivery')
                    <div class="info-row">
                        <span class="info-label">Tipo:</span>
                        <span class="info-value">🚚 Envío a domicilio</span>
                    </div>
                    @if($order->billing_address)
                        <div class="info-row">
                            <span class="info-label">Dirección:</span>
                            <span class="info-value">📍 {{ $order->billing_address }}</span>
                        </div>
                    @endif
                @else
                    <div class="info-row">
                        <span class="info-label">Tipo:</span>
                        <span class="info-value">🏪 Recojo en tienda</span>
                    </div>
                @endif

                @if($order->notes)
                    <div class="info-row">
                        <span class="info-label">Nota:</span>
                        <span class="info-value">{{ $order->notes }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Products -->
        <div class="section">
            <div class="section-title products">🛒 PRODUCTOS SOLICITADOS</div>
            <table class="products-table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Producto</th>
                        <th style="width: 20%;">Precio Unit.</th>
                        <th style="width: 10%;">Cant.</th>
                        <th style="width: 20%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td class="product-name">{{ $item->product_name }}</td>
                            <td class="product-price">S/ {{ number_format($item->unit_price, 2) }}</td>
                            <td class="product-qty">x{{ $item->quantity }}</td>
                            <td class="product-total">S/ {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="section">
            <div class="section-title totals">💰 RESUMEN DE TOTALES</div>
            <div class="totals-section">
                <div class="totals-row">
                    <span class="total-label">Subtotal:</span>
                    <span class="total-value">S/ {{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->tax > 0)
                    <div class="totals-row">
                        <span class="total-label">IGV ({{ $order->tax_rate }}%):</span>
                        <span class="total-value">S/ {{ number_format($order->tax, 2) }}</span>
                    </div>
                @endif
                <div class="totals-row final">
                    <span class="total-label">TOTAL:</span>
                    <span class="total-value">S/ {{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Disclaimer -->
        <div class="disclaimer">
            <div class="disclaimer-title">⚠️ IMPORTANTE</div>
            <div class="disclaimer-text">{{ $disclaimer }}</div>
        </div>

        <!-- Contact Information -->
        <div class="contact-info">
            @if($store->whatsapp)
                <div class="contact-row">
                    <span class="contact-label">📱 WhatsApp:</span>
                    <span class="contact-value">{{ $store->whatsapp }}</span>
                </div>
            @endif
            @if($store->phone)
                <div class="contact-row">
                    <span class="contact-label">☎️ Teléfono:</span>
                    <span class="contact-value">{{ $store->phone }}</span>
                </div>
            @endif
            <div class="contact-row">
                <span class="contact-label">🌐 Tienda:</span>
                <span class="contact-value">{{ config('app.url') }}/{{ $store->slug }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div>Generado automáticamente por MiNegocioPe</div>
            <div>{{ $generated_at->format('d/m/Y H:i:s') }}</div>
        </div>
    </div>
</body>

</html>