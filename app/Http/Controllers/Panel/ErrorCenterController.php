<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Exceptions\TooManyOperationsException;
use App\Models\OrderReceipt;
use App\Services\DeliverOrderReceiptService;
use App\Services\LogActivityService;
use App\Services\Operations\ErrorCenterService;
use App\Services\RateLimiterService;
use App\Services\Sunat\GenerateSunatXmlService;
use App\Services\Sunat\SendSunatReceiptService;
use App\Services\Sunat\SignSunatXmlService;
use App\Services\Sunat\ProcessSunatCdrService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ErrorCenterController extends Controller
{
    /**
     * Solo owner puede acceder.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->user()->role !== 'owner') {
                abort(403, 'Solo el propietario puede acceder al centro de errores.');
            }
            return $next($request);
        });
    }

    /**
     * Lista todos los errores operativos.
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $errors = ErrorCenterService::getErrors($store);

        // Combinar todos los errores en una lista unificada
        $allErrors = collect()
            ->merge($errors['failed_deliveries'] ?? [])
            ->merge($errors['sunat_rejected'] ?? [])
            ->merge($errors['whatsapp_failed'] ?? [])
            ->sortByDesc('created_at')
            ->values();

        return view('panel.errors.index', [
            'errors' => $allErrors,
            'grouped' => $errors,
        ]);
    }

    /**
     * Reintenta la entrega de una boleta.
     */
    public function retryDelivery(Request $request, OrderReceipt $receipt): RedirectResponse
    {
        // Blindado: buscar con scope de store
        $store = $request->user()->store;
        $receipt = OrderReceipt::forStore($store->id)->findOrFail($receipt->id);
        
        $this->authorize('view', $receipt);

        try {
            // Rate limiting: máximo 10 reintentos manuales por hora por tienda
            RateLimiterService::hit(
                store: $request->user()->store,
                key: 'receipt.resend',
                maxAttempts: 10,
                decaySeconds: 3600
            );
            
            DeliverOrderReceiptService::deliver($receipt);

            return back()->with('success', 'Entrega reintentada exitosamente.');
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
            return back()->with('error', 'Error al reintentar entrega: ' . $e->getMessage());
        }
    }

    /**
     * Reintenta el envío a SUNAT de una boleta.
     */
    public function retrySunat(Request $request, OrderReceipt $receipt): RedirectResponse
    {
        // Blindado: buscar con scope de store
        $store = $request->user()->store;
        $receipt = OrderReceipt::forStore($store->id)->findOrFail($receipt->id);
        
        $this->authorize('view', $receipt);

        try {
            // Rate limiting: máximo 5 reintentos SUNAT manuales por hora por tienda
            RateLimiterService::hit(
                store: $request->user()->store,
                key: 'sunat.retry',
                maxAttempts: 5,
                decaySeconds: 3600
            );
            
            // Procesar directamente (similar a SendReceiptToSunat listener)
            $receipt->refresh(['store', 'order']);
            
            // 1. Generar XML UBL
            $xml = GenerateSunatXmlService::generate($receipt);
            
            // 2. Firmar XML
            $signedXml = SignSunatXmlService::sign($xml, $receipt->store);
            
            // 3. Enviar a SUNAT (ya tiene rate limit interno)
            $result = SendSunatReceiptService::send($receipt, $signedXml);
            
            // 4. Procesar respuesta
            DB::transaction(function () use ($receipt, $result) {
                if (isset($result['status']) && $result['status'] === 'accepted') {
                    // Procesar CDR inmediato
                    ProcessSunatCdrService::process($receipt, [
                        'aceptada_por_sunat' => true,
                        'codigo_hash' => $result['cdr_hash'] ?? null,
                        'sunat_description' => 'Comprobante aceptado por SUNAT',
                        'enlaces' => [
                            'xml' => $result['cdr_xml_link'] ?? null,
                            'pdf' => $result['cdr_pdf_link'] ?? null,
                        ],
                    ]);
                } else {
                    // Estado "sent" si solo tenemos ticket
                    $receipt->update([
                        'sunat_status' => 'sent',
                        'sunat_ticket' => $result['ticket'] ?? null,
                        'sunat_response' => $result['response'] ?? null,
                        'sunat_xml_path' => $result['xml_path'] ?? null,
                    ]);
                }
            });

            return back()->with('success', 'Reenvío a SUNAT exitoso.');
        } catch (TooManyOperationsException $e) {
            // Auditoría cuando se bloquea
            LogActivityService::log(
                store: $request->user()->store,
                action: 'rate_limited_sunat',
                subject: $receipt,
                user: $request->user(),
                metadata: ['key' => 'sunat.retry']
            );
            
            // Mensaje UX amigable
            return back()->with('error', 'Has realizado demasiadas operaciones. Intenta nuevamente en unos minutos.');
        } catch (\Exception $e) {
            Log::error('Error al reintentar SUNAT desde panel', [
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
            ]);
            
            return back()->with('error', 'Error al reintentar SUNAT: ' . $e->getMessage());
        }
    }

    /**
     * Marca un error como resuelto.
     */
    public function markResolved(Request $request, string $type, int $id): RedirectResponse
    {
        $store = $request->user()->store;

        try {
            ErrorCenterService::markResolved($store, $type, $id);

            return back()->with('success', 'Error marcado como resuelto.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al marcar como resuelto: ' . $e->getMessage());
        }
    }
}

