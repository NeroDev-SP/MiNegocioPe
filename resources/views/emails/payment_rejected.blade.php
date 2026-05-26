<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <h2>❌ Pago rechazado</h2>
    <p>Hola,</p>
    <p>Tu pago por <strong>S/ {{ number_format($payment->amount, 2) }}</strong> fue rechazado.</p>
    <p>Motivo: {{ $payment->metadata['reject_reason'] ?? 'No especificado' }}</p>
    <p>Puedes intentar el pago nuevamente desde la tienda.</p>
    <p><strong>MiNegocioPe</strong></p>
</body>
</html>

