<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Exceptions\PlanLimitExceededException;
use App\Models\PaymentProof;
use App\Services\ApproveRejectPaymentProofService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PaymentProofController extends Controller
{
    public function approve(Request $request, PaymentProof $proof): RedirectResponse
    {
        // Blindado: buscar con scope de store vía payment.order
        $store = $request->user()->store;
        $proof = PaymentProof::forStore($store->id)->findOrFail($proof->id);
        
        $this->authorize('approve', $proof);

        try {
            ApproveRejectPaymentProofService::approve($proof);
            return back()->with('success', 'Comprobante aprobado correctamente.');
        } catch (PlanLimitExceededException $e) {
            // Mensaje UX amigable (sin detalles técnicos)
            return back()->with('error', 'Has llegado al límite de boletas de tu plan. Actualiza tu plan para continuar.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al aprobar el comprobante: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, PaymentProof $proof): RedirectResponse
    {
        // Blindado: buscar con scope de store vía payment.order
        $store = $request->user()->store;
        $proof = PaymentProof::forStore($store->id)->findOrFail($proof->id);
        
        $this->authorize('reject', $proof);

        try {
            ApproveRejectPaymentProofService::reject($proof);
            return back()->with('success', 'Comprobante rechazado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al rechazar el comprobante: ' . $e->getMessage());
        }
    }
}
