<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

/**
 * Servicio para generación de tickets PDF de pedidos
 *
 * ⚠️ REGLA CRÍTICA: Los tickets se generan automáticamente al confirmar pedido
 * - Se almacenan en storage/app/tickets/{year}/{month}/
 * - Se descargan automáticamente en el navegador del cliente
 * - NO se envían por email (solo descarga directa)
 */
class OrderTicketService
{
    /**
     * Genera un ticket PDF para un pedido y lo almacena
     *
     * @param Order $order Pedido para generar ticket
     * @return array Datos del ticket generado (path, filename, download_url)
     */
    public static function generateTicket(Order $order): array
    {
        // Generar nombre del archivo
        $filename = self::generateFilename($order);

        // Generar ruta de almacenamiento
        $storagePath = self::getStoragePath($order->created_at);
        $fullPath = $storagePath . '/' . $filename;

        // Generar el PDF
        $pdf = self::createPDF($order);

        // Almacenar el archivo
        Storage::disk('local')->put('tickets/' . $fullPath, $pdf->output());

        return [
            'filename' => $filename,
            'storage_path' => 'tickets/' . $fullPath,
            'download_url' => route('ticket.download', ['order' => $order->id]),
            'file_size' => Storage::disk('local')->size('tickets/' . $fullPath),
            'generated_at' => Carbon::now(),
        ];
    }

    /**
     * Crea el PDF del ticket usando la plantilla
     *
     * @param Order $order Pedido
     * @return \Barryvdh\DomPDF\PDF
     */
    private static function createPDF(Order $order): \Barryvdh\DomPDF\PDF
    {
        $data = [
            'order' => $order,
            'store' => $order->store,
            'items' => $order->items()->with('product')->get(),
            'generated_at' => Carbon::now(),
            'disclaimer' => 'Este documento no es un comprobante de pago. Es un registro de tu pedido.',
        ];

        return Pdf::loadView('tickets.order-ticket', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'Arial',
                'isPhpEnabled' => true,
                'isRemoteEnabled' => false, // Seguridad: no cargar recursos externos
                'defaultMediaType' => 'print',
                'isFontSubsettingEnabled' => true,
            ]);
    }

    /**
     * Obtiene el contenido de un ticket para descarga
     *
     * @param Order $order Pedido
     * @return array Datos del archivo para descarga
     * @throws \Exception Si no existe el ticket
     */
    public static function getTicketForDownload(Order $order): array
    {
        $filename = self::generateFilename($order);
        $storagePath = self::getStoragePath($order->created_at);
        $fullPath = 'tickets/' . $storagePath . '/' . $filename;

        if (!Storage::disk('local')->exists($fullPath)) {
            // Si no existe, regenerar automáticamente
            $ticketData = self::generateTicket($order);
            $fullPath = $ticketData['storage_path'];
        }

        return [
            'content' => Storage::disk('local')->get($fullPath),
            'filename' => $filename,
            'mime_type' => 'application/pdf',
            'size' => Storage::disk('local')->size($fullPath),
        ];
    }

    /**
     * Verifica si existe un ticket para un pedido
     *
     * @param Order $order Pedido a verificar
     * @return bool True si existe el ticket
     */
    public static function ticketExists(Order $order): bool
    {
        $filename = self::generateFilename($order);
        $storagePath = self::getStoragePath($order->created_at);
        $fullPath = 'tickets/' . $storagePath . '/' . $filename;

        return Storage::disk('local')->exists($fullPath);
    }

    /**
     * Elimina el ticket de un pedido (si existe)
     *
     * @param Order $order Pedido
     * @return bool True si se eliminó exitosamente
     */
    public static function deleteTicket(Order $order): bool
    {
        $filename = self::generateFilename($order);
        $storagePath = self::getStoragePath($order->created_at);
        $fullPath = 'tickets/' . $storagePath . '/' . $filename;

        if (Storage::disk('local')->exists($fullPath)) {
            return Storage::disk('local')->delete($fullPath);
        }

        return true; // No existe, consideramos éxito
    }

    /**
     * Obtiene estadísticas de tickets generados
     *
     * @param Carbon|null $from Fecha desde
     * @param Carbon|null $to Fecha hasta
     * @return array Estadísticas de tickets
     */
    public static function getTicketStats(?Carbon $from = null, ?Carbon $to = null): array
    {
        $from = $from ?: Carbon::now()->startOfMonth();
        $to = $to ?: Carbon::now()->endOfMonth();

        // Contar archivos en el rango de fechas
        $ticketPath = 'tickets/';
        $files = Storage::disk('local')->allFiles($ticketPath);

        $stats = [
            'total_tickets' => 0,
            'total_size_mb' => 0,
            'period' => [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
            ],
        ];

        foreach ($files as $file) {
            $fileDate = Carbon::createFromTimestamp(Storage::disk('local')->lastModified($file));

            if ($fileDate->between($from, $to)) {
                $stats['total_tickets']++;
                $stats['total_size_mb'] += Storage::disk('local')->size($file);
            }
        }

        $stats['total_size_mb'] = round($stats['total_size_mb'] / 1024 / 1024, 2);

        return $stats;
    }

    /**
     * Genera el nombre del archivo del ticket
     *
     * @param Order $order Pedido
     * @return string Nombre del archivo
     */
    private static function generateFilename(Order $order): string
    {
        return sprintf(
            'ticket_%d_%s.pdf',
            $order->id,
            $order->created_at->format('Ymd_His')
        );
    }

    /**
     * Genera la ruta de almacenamiento basada en la fecha
     *
     * @param Carbon $date Fecha del pedido
     * @return string Ruta relativa (año/mes)
     */
    private static function getStoragePath(Carbon $date): string
    {
        return $date->format('Y/m');
    }

    /**
     * Limpia tickets antiguos (housekeeping)
     *
     * @param int $olderThanDays Días de antigüedad para eliminar
     * @return array Resultado de la limpieza
     */
    public static function cleanupOldTickets(int $olderThanDays = 90): array
    {
        $cutoffDate = Carbon::now()->subDays($olderThanDays);
        $ticketPath = 'tickets/';
        $files = Storage::disk('local')->allFiles($ticketPath);

        $deleted = 0;
        $sizeFreed = 0;

        foreach ($files as $file) {
            $fileDate = Carbon::createFromTimestamp(Storage::disk('local')->lastModified($file));

            if ($fileDate->lt($cutoffDate)) {
                $sizeFreed += Storage::disk('local')->size($file);
                Storage::disk('local')->delete($file);
                $deleted++;
            }
        }

        return [
            'deleted_files' => $deleted,
            'size_freed_mb' => round($sizeFreed / 1024 / 1024, 2),
            'cutoff_date' => $cutoffDate->format('Y-m-d H:i:s'),
        ];
    }
}
