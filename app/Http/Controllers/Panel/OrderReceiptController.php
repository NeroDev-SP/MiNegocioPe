<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CreateOrderReceiptService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderReceiptController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        // Blindado: buscar con scope de store
        $store = $request->user()->store;
        $order = Order::forStore($store->id)->findOrFail($order->id);
        
        $this->authorize('update', $order);

        // La orden debe estar pagada y tener un pago
        if (!$order->isPaid()) {
            return back()->with('error', 'La orden debe estar pagada para emitir una boleta.');
        }

        $payment = $order->payment ?? $order->payments()->where('status', 'paid')->first();

        if (!$payment) {
            return back()->with('error', 'No se encontró un pago aprobado para esta orden.');
        }

        try {
            CreateOrderReceiptService::create($order, $payment);
            return back()->with('success', 'Boleta emitida correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al emitir boleta: ' . $e->getMessage());
        }
    }
}

