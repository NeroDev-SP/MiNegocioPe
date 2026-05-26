<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Exceptions\TooManyOperationsException;
use App\Models\OrderReceipt;
use App\Services\DeliverOrderReceiptService;
use App\Services\Exports\ListReceiptsService;
use App\Services\LogActivityService;
use App\Services\RateLimiterService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ReceiptController extends Controller
{
    /**
     * Lista todas las boletas de la tienda.
     */
    public function index(Request $request)
    {
        $receipts = ListReceiptsService::list($request->user()->store);

        return view('panel.receipts.index', compact('receipts'));
    }

    /**
     * Descarga el PDF de una boleta.
     */
    public function download(Request $request, OrderReceipt $receipt)
    {
        // Blindado: buscar con scope de store
        $store = $request->user()->store;
        $receipt = OrderReceipt::forStore($store->id)->findOrFail($receipt->id);
        
        $this->authorize('view', $receipt);

        $pdfPath = sprintf(
            'receipts/store_%d/boleta_%d.pdf',
            $receipt->store_id,
            $receipt->number
        );

        if (!Storage::disk('local')->exists($pdfPath)) {
            // Si no existe, generarlo
            $pdfPath = \App\Services\GenerateOrderReceiptPdfService::generate($receipt);
        }

        return Storage::disk('local')->download($pdfPath, "boleta-{$receipt->formatted_number}.pdf");
    }

    /**
     * Reenvía la boleta al cliente (WhatsApp/Email).
     * Solo owner puede hacer esto.
     */
    public function resend(Request $request, OrderReceipt $receipt): RedirectResponse
    {
        // Blindado: buscar con scope de store
        $store = $request->user()->store;
        $receipt = OrderReceipt::forStore($store->id)->findOrFail($receipt->id);
        
        $this->authorize('view', $receipt);

        // Solo owner puede reenviar
        if ($request->user()->role !== 'owner') {
            abort(403, 'Solo el propietario puede reenviar boletas.');
        }

        try {
            // Rate limiting: máximo 10 reenvíos / hora / tienda
            RateLimiterService::hit(
                store: $request->user()->store,
                key: 'receipt.resend',
                maxAttempts: 10,
                decaySeconds: 3600
            );
            
            DeliverOrderReceiptService::deliver($receipt);

            return back()->with('success', 'Boleta reenviada exitosamente al cliente.');
        } catch (TooManyOperationsException $e) {
            // Auditoría cuando se bloquea
            LogActivityService::log(
                store: $request->user()->store,
                action: 'rate_limited_resend',
                subject: $receipt,
                user: $request->user(),
                metadata: ['key' => 'receipt.resend']
            );
            
            // Mensaje UX amigable
            return back()->with('error', 'Has realizado demasiadas operaciones. Intenta nuevamente en unos minutos.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al reenviar boleta: ' . $e->getMessage());
        }
    }
}

