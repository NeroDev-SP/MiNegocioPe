<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderTicketService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Controller para manejo de descarga de tickets PDF
 *
 * ⚠️ REGLA CRÍTICA: Los tickets solo se descargan, NO se envían por email
 * - Descarga directa desde el navegador del cliente
 * - Regeneración automática si no existe
 * - Control de acceso por orden específica
 */
class TicketController extends Controller
{
    /**
     * Descarga el ticket PDF de un pedido
     *
     * @param Order $order Pedido del cual descargar el ticket
     * @return BinaryFileResponse|Response
     */
    public function download(Order $order)
    {
        try {
            // Verificar que el pedido existe y está accesible
            if (!$order) {
                abort(404, 'Pedido no encontrado');
            }

            // Obtener el ticket para descarga
            $ticketData = OrderTicketService::getTicketForDownload($order);

            // Crear respuesta de descarga
            return response($ticketData['content'])
                ->header('Content-Type', $ticketData['mime_type'])
                ->header('Content-Disposition', 'attachment; filename="' . $ticketData['filename'] . '"')
                ->header('Content-Length', $ticketData['size'])
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');

        } catch (\Exception $e) {
            // Log del error
            \Log::error('Error descargando ticket', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'No se pudo generar el ticket. Inténtalo nuevamente.',
                'order_id' => $order->id
            ], 500);
        }
    }

    /**
     * Visualiza el ticket PDF en el navegador (sin descarga)
     *
     * @param Order $order Pedido del cual mostrar el ticket
     * @return Response
     */
    public function preview(Order $order)
    {
        try {
            // Verificar que el pedido existe
            if (!$order) {
                abort(404, 'Pedido no encontrado');
            }

            // Obtener el ticket para preview
            $ticketData = OrderTicketService::getTicketForDownload($order);

            // Mostrar en el navegador
            return response($ticketData['content'])
                ->header('Content-Type', $ticketData['mime_type'])
                ->header('Content-Disposition', 'inline; filename="' . $ticketData['filename'] . '"')
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate');

        } catch (\Exception $e) {
            \Log::error('Error previsualizando ticket', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            abort(500, 'Error al generar la vista previa del ticket');
        }
    }

    /**
     * Regenera un ticket existente (para administradores)
     *
     * @param Order $order Pedido del cual regenerar el ticket
     * @return \Illuminate\Http\JsonResponse
     */
    public function regenerate(Order $order)
    {
        try {
            // Solo administradores y owners pueden regenerar
            $user = auth()->user();
            if (!$user || (!$user->isAdmin() && $order->store_id !== $user->store_id)) {
                abort(403, 'No tienes permisos para regenerar este ticket');
            }

            // Eliminar ticket anterior si existe
            OrderTicketService::deleteTicket($order);

            // Generar nuevo ticket
            $ticketData = OrderTicketService::generateTicket($order);

            return response()->json([
                'success' => true,
                'message' => 'Ticket regenerado exitosamente',
                'ticket_data' => [
                    'filename' => $ticketData['filename'],
                    'download_url' => $ticketData['download_url'],
                    'generated_at' => $ticketData['generated_at']->format('d/m/Y H:i:s'),
                    'file_size_kb' => round($ticketData['file_size'] / 1024, 1)
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Error regenerando ticket', [
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'No se pudo regenerar el ticket'
            ], 500);
        }
    }

    /**
     * Verifica el estado de un ticket
     *
     * @param Order $order Pedido a verificar
     * @return \Illuminate\Http\JsonResponse
     */
    public function status(Order $order)
    {
        try {
            $exists = OrderTicketService::ticketExists($order);

            return response()->json([
                'order_id' => $order->id,
                'ticket_exists' => $exists,
                'download_url' => $exists ? route('ticket.download', ['order' => $order->id]) : null,
                'preview_url' => $exists ? route('ticket.preview', ['order' => $order->id]) : null,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error verificando estado del ticket',
                'order_id' => $order->id
            ], 500);
        }
    }

    /**
     * Obtiene estadísticas de tickets para administradores
     *
     * @param Request $request Parámetros de filtro (from, to)
     * @return \Illuminate\Http\JsonResponse
     */
    public function stats(Request $request)
    {
        // Solo administradores
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Solo administradores pueden ver estadísticas');
        }

        try {
            $from = $request->has('from') ? \Carbon\Carbon::parse($request->from) : null;
            $to = $request->has('to') ? \Carbon\Carbon::parse($request->to) : null;

            $stats = OrderTicketService::getTicketStats($from, $to);

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error obteniendo estadísticas'
            ], 500);
        }
    }
}
