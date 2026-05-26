<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionInvoice;
use App\Services\Billing\PaySubscriptionInvoiceService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class BillingInvoiceController extends Controller
{
    /**
     * Constructor: solo owner puede acceder.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->user()->role !== 'owner') {
                abort(403, 'Solo el propietario puede acceder a la facturación.');
            }
            return $next($request);
        });
    }

    /**
     * Lista todas las facturas de suscripción.
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $invoices = SubscriptionInvoice::forStore($store->id)
            ->with(['subscription'])
            ->latest()
            ->get();

        return view('panel.billing.invoices.index', compact('invoices'));
    }

    /**
     * Muestra el detalle de una factura.
     */
    public function show(Request $request, SubscriptionInvoice $invoice)
    {
        $store = $request->user()->store;

        // Blindado: verificar que la invoice pertenece al store
        if ($invoice->store_id !== $store->id) {
            abort(403, 'No autorizado.');
        }

        $invoice->load(['subscription', 'payment']);

        return view('panel.billing.invoices.show', compact('invoice'));
    }

    /**
     * Procesa el pago manual con comprobante.
     */
    public function pay(Request $request, SubscriptionInvoice $invoice): RedirectResponse
    {
        $store = $request->user()->store;

        // Blindado: verificar que la invoice pertenece al store
        if ($invoice->store_id !== $store->id) {
            abort(403, 'No autorizado.');
        }

        if (!$invoice->isPending()) {
            return back()->with('error', 'Esta factura ya no está pendiente.');
        }

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        try {
            // Guardar el comprobante
            $path = $request->file('proof')->store('payment-proofs/subscription-invoices', 'local');

            // Crear el pago directamente (sin PaymentProof separado para facturas)
            // El Payment tendrá subscription_invoice_id
            PaySubscriptionInvoiceService::pay($invoice, $path, 'manual');

            return back()->with('success', 'Comprobante enviado. La factura será verificada y marcada como pagada.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al procesar el pago: ' . $e->getMessage());
        }
    }
}

