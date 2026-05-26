<?php

namespace App\Http\Controllers\Panel;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        // Placeholder para futuras implementaciones
        return view('panel.payments.index');
    }

    public function show($id)
    {
        // Placeholder
        return abort(404);
    }

    public function markAsPaid(Order $order)
    {
        // Verificar propiedad
        if ($order->store_id !== auth()->user()->store_id) {
            abort(403);
        }

        // Actualizar estados
        $order->update([
            'payment_status' => PaymentStatus::PAID,
            'status' => OrderStatus::CONFIRMED, // Asumimos que si paga, se confirma
        ]);

        return back()->with('success', 'Pedido marcado como pagado exitosamente.');
    }
}
