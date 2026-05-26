<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <h2>✅ Pago aprobado</h2>
    <p>Hola,</p>
    <p>Tu pago por <strong>S/ {{ number_format($payment->amount, 2) }}</strong> ha sido aprobado.</p>
    <p>Pedido #{{ $payment->order->id }}</p>
    <p>Gracias por usar <strong>MiNegocioPe</strong>.</p>
</body>
</html>

