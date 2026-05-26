<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Boleta - {{ $store->business_name ?? $store->name }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4f46e5;
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .receipt-info {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #e5e7eb;
        }
        .receipt-number {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
            margin: 10px 0;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
            color: #059669;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #4f46e5;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $store->business_name ?? $store->name }}</h1>
        <p>Gracias por tu compra</p>
    </div>

    <div class="content">
        <p>Hola{{ isset($customer['name']) ? ' ' . $customer['name'] : '' }},</p>

        <p>Tu compra fue confirmada. Aquí tienes los detalles de tu boleta:</p>

        <div class="receipt-info">
            <p><strong>Boleta N°:</strong></p>
            <p class="receipt-number">{{ $receipt->formatted_number }}</p>

            <p><strong>Fecha de emisión:</strong> {{ $receipt->issued_at->format('d/m/Y H:i') }}</p>

            <p class="total">Total: S/ {{ number_format($receipt->total, 2) }}</p>
        </div>

        <p>Tu boleta electrónica está adjunta en este email en formato PDF.</p>

        @if(isset($receipt->sunat_status) && $receipt->sunat_status === 'accepted')
            <p style="background-color: #d1fae5; padding: 15px; border-radius: 6px; border-left: 4px solid #059669; margin: 20px 0;">
                ✅ <strong>Comprobante electrónico aceptado por SUNAT</strong>
            </p>
        @endif

        <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>

        <p>Saludos,<br>
        <strong>{{ $store->business_name ?? $store->name }}</strong></p>
    </div>

    <div class="footer">
        <p>Este es un email automático. Por favor no respondas a este mensaje.</p>
        <p>MiNegocioPe - Sistema de facturación electrónica</p>
    </div>
</body>
</html>

