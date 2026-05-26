<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionInvoice;
use App\Services\Billing\PaySubscriptionInvoiceService;
use App\Services\Operations\DashboardMetricsService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class BillingController extends Controller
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
     * Muestra la página de facturación.
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $subscription = $store->subscription;

        if (!$subscription) {
            return redirect()->route('panel.dashboard')
                ->with('error', 'No tienes una suscripción activa.');
        }

        // Obtener métricas del plan (consumo vs límite)
        $planMetrics = DashboardMetricsService::getMetrics($store);
        $planMetrics = $planMetrics['plan_metrics'] ?? null;

        // Obtener invoices recientes
        $invoices = SubscriptionInvoice::forStore($store->id)
            ->with(['subscription'])
            ->latest()
            ->limit(10)
            ->get();

        return view('panel.billing.index', [
            'subscription' => $subscription,
            'planMetrics' => $planMetrics,
            'invoices' => $invoices,
        ]);
    }

    /**
     * Marca una factura como pagada (solo owner).
     */
    public function markAsPaid(Request $request, SubscriptionInvoice $invoice): RedirectResponse
    {
        $store = $request->user()->store;

        // Blindado: verificar que la invoice pertenece al store
        if ($invoice->store_id !== $store->id) {
            abort(403, 'No autorizado.');
        }

        try {
            PaySubscriptionInvoiceService::pay($invoice, null, 'manual');

            return back()->with('success', 'Factura marcada como pagada correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al marcar como pagado: ' . $e->getMessage());
        }
    }
}
