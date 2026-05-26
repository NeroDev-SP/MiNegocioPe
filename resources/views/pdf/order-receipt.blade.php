<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Boleta {{ $receipt->formatted_number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 20px;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        .receipt-info {
            margin: 20px 0;
        }
        .receipt-info p {
            margin: 5px 0;
        }
        .receipt-number {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        td {
            text-align: right;
        }
        td:first-child {
            text-align: left;
        }
        .totals {
            margin-top: 20px;
            margin-left: auto;
            width: 300px;
        }
        .totals table {
            margin: 0;
        }
        .totals td {
            border: none;
            padding: 5px 10px;
            text-align: right;
        }
        .totals td:first-child {
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        .total-row {
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }
        .total-row td {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .customer-info {
            background-color: #f9f9f9;
            padding: 10px;
            margin: 15px 0;
            border: 1px solid #ddd;
        }
        .customer-info p {
            margin: 3px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $store->business_name ?? $store->name }}</h1>
        @if($store->ruc)
        <p><strong>RUC:</strong> {{ $store->ruc }}</p>
        @endif
        @if($store->address)
        <p>{{ $store->address }}</p>
        @endif
        @if($store->phone)
        <p>Teléfono: {{ $store->phone }}</p>
        @endif
    </div>

    <div class="receipt-info">
        <p class="receipt-number">BOLETA DE VENTA ELECTRÓNICA N° {{ $receipt->formatted_number }}</p>
        <p><strong>Fecha de emisión:</strong> {{ $receipt->issued_at->format('d/m/Y') }}</p>
        <p><strong>Hora:</strong> {{ $receipt->issued_at->format('H:i:s') }}</p>
    </div>

    <div class="customer-info">
        <p><strong>CLIENTE:</strong></p>
        @if($customer && ($customer['name'] ?? null))
            <p><strong>Nombre:</strong> {{ $customer['name'] }}</p>
            @if(isset($customer['document']) && $customer['document'])
                <p><strong>Documento:</strong> {{ $customer['document'] }}</p>
            @endif
        @else
            <p><strong>Consumidor final</strong></p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40%;">Descripción</th>
                <th style="width: 15%;">Cant.</th>
                <th style="width: 20%;">Precio Unit.</th>
                <th style="width: 25%;">Importe</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item['product_name'] ?? 'Producto' }}</td>
                <td>{{ $item['quantity'] ?? 0 }}</td>
                <td>S/ {{ number_format($item['price'] ?? 0, 2) }}</td>
                <td>S/ {{ number_format($item['subtotal'] ?? 0, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td>OP. GRAVADAS:</td>
                <td>S/ {{ number_format($receipt->subtotal, 2) }}</td>
            </tr>
            @if($receipt->tax > 0)
            <tr>
                <td>IGV (18%):</td>
                <td>S/ {{ number_format($receipt->tax, 2) }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td>IMPORTE TOTAL:</td>
                <td>S/ {{ number_format($receipt->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        @if(isset($receipt->sunat_status) && $receipt->sunat_status === 'accepted')
            <p><strong>✅ COMPROBANTE ELECTRÓNICO ACEPTADO POR SUNAT</strong></p>
            @if(isset($receipt->sunat_response['cdr_hash']))
                <p>Código Hash: <span style="font-family: monospace;">{{ $receipt->sunat_response['cdr_hash'] }}</span></p>
            @endif
            @if(isset($receipt->sunat_accepted_at))
                <p>Aceptado el: {{ \Carbon\Carbon::parse($receipt->sunat_accepted_at)->format('d/m/Y H:i:s') }}</p>
            @endif
        @elseif(isset($receipt->sunat_status) && $receipt->sunat_status === 'rejected')
            <p style="color: #dc2626;"><strong>❌ COMPROBANTE RECHAZADO POR SUNAT</strong></p>
            @if(isset($receipt->sunat_error))
                <p>Motivo: {{ $receipt->sunat_error }}</p>
            @endif
        @elseif(isset($receipt->sunat_status) && in_array($receipt->sunat_status, ['sent', 'pending']))
            <p>🔄 Enviando a SUNAT...</p>
        @else
            <p>Esta es una boleta electrónica interna generada por MiNegocioPe</p>
            <p>No constituye comprobante fiscal validado por SUNAT</p>
            <p>Válida para control interno y rendición de gastos</p>
        @endif
    </div>
</body>
</html>

