<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

/**
 * Servicio para manejo de WhatsApp
 *
 * ⚠️ REGLA CRÍTICA: Solo enlaces wa.me, NO APIs externas
 * - Genera URLs para abrir WhatsApp con mensaje pre-llenado
 * - Formatea números telefónicos para Perú
 * - Crea mensajes contextuales para pedidos
 */
class WhatsAppService
{
    /**
     * Genera una URL de WhatsApp (wa.me) con mensaje pre-llenado
     *
     * @param string $phone Número de teléfono (con o sin formato)
     * @param string $message Mensaje a pre-llenar
     * @return string URL completa de wa.me
     */
    public static function generateUrl(
        string $phone,
        string $message = "",
    ): string {
        $formattedPhone = self::formatPhoneNumber($phone);
        $encodedMessage = urlencode($message);

        return "https://wa.me/{$formattedPhone}?text={$encodedMessage}";
    }

    /**
     * Genera URL de WhatsApp para contactar sobre un pedido específico
     *
     * @param Order $order Pedido sobre el cual consultar
     * @param string|null $customMessage Mensaje personalizado (opcional)
     * @return string URL de WhatsApp con mensaje contextual
     */
    public static function generateOrderUrl(
        Order $order,
        ?string $customMessage = null,
    ): string {
        $storePhone = $order->store->whatsapp ?: $order->store->phone;

        if (!$storePhone) {
            Log::warning(
                "Store without WhatsApp/phone for order URL generation",
                [
                    "store_id" => $order->store_id,
                    "order_id" => $order->id,
                ],
            );
            return "#"; // Fallback para evitar errores
        }

        $message = $customMessage ?: self::generateOrderMessage($order);

        return self::generateUrl($storePhone, $message);
    }

    /**
     * Genera URL de WhatsApp para contactar a una tienda (genérico)
     *
     * @param \App\Models\Store $store Tienda a contactar
     * @param string $message Mensaje a enviar
     * @return string URL de WhatsApp
     */
    public static function generateStoreUrl(
        $store,
        string $message = "Hola! Me interesa conocer más sobre sus productos.",
    ): string {
        $storePhone = $store->whatsapp ?: $store->phone;

        if (!$storePhone) {
            return "#";
        }

        return self::generateUrl($storePhone, $message);
    }

    /**
     * Genera mensaje automático para un pedido específico
     *
     * @param Order $order Pedido
     * @return string Mensaje formateado
     */
    public static function generateOrderMessage(Order $order): string
    {
        $storeName = $order->store->name;
        $orderNumber = $order->id;
        $customerName = $order->customer_name;
        $total = number_format($order->total, 2);

        $message = "Hola! Acabo de realizar el pedido #{$orderNumber} en {$storeName}.\n\n";
        $message .= "📋 **Detalles del pedido:**\n";
        $message .= "• Cliente: {$customerName}\n";
        $message .= "• Total: S/ {$total}\n\n";

        // Agregar detalles de entrega
        if ($order->document_type === "delivery") {
            $message .= "🚚 **Entrega:** Envío a domicilio\n";
            if ($order->billing_address) {
                $message .= "📍 Dirección: {$order->billing_address}\n\n";
            }
        } else {
            $message .= "🏪 **Entrega:** Recojo en tienda\n\n";
        }

        $message .= "¿Cómo puedo proceder con el pago y la entrega?";

        return $message;
    }

    /**
     * Genera mensaje para consulta general sobre productos
     *
     * @param \App\Models\Store $store Tienda
     * @param \App\Models\Product|null $product Producto específico (opcional)
     * @return string Mensaje formateado
     */
    public static function generateProductInquiryMessage(
        $store,
        $product = null,
    ): string {
        $message = "Hola! Me interesa consultar ";

        if ($product) {
            $message .= "sobre el producto: *{$product->name}*\n\n";
            $message .=
                "💰 Precio: S/ " . number_format($product->price, 2) . "\n\n";
            $message .= "¿Está disponible? ¿Cómo puedo realizar la compra?";
        } else {
            $message .= "sobre sus productos.\n\n";
            $message .=
                "¿Podrían brindarme más información sobre disponibilidad y precios?";
        }

        return $message;
    }

    /**
     * Formatea un número telefónico para Perú (código +51)
     *
     * @param string $phone Número telefónico
     * @return string Número formateado para wa.me
     */
    private static function formatPhoneNumber(string $phone): string
    {
        // Limpiar el número de caracteres no numéricos
        $cleanPhone = preg_replace("/[^0-9]/", "", $phone);

        // Si ya tiene código de país (+51), mantenerlo
        if (str_starts_with($cleanPhone, "51") && strlen($cleanPhone) === 11) {
            return $cleanPhone;
        }

        // Si es número local de 9 dígitos, agregar código de país
        if (strlen($cleanPhone) === 9) {
            return "51" . $cleanPhone;
        }

        // Si empieza con 0, removerlo y agregar código de país
        if (str_starts_with($cleanPhone, "0") && strlen($cleanPhone) === 10) {
            return "51" . substr($cleanPhone, 1);
        }

        // Fallback: devolver tal como está (para casos especiales)
        return $cleanPhone;
    }

    /**
     * Valida que un número telefónico sea válido para Perú
     *
     * @param string $phone Número a validar
     * @return bool True si es válido
     */
    public static function validatePeruvianPhone(string $phone): bool
    {
        $cleanPhone = preg_replace("/[^0-9]/", "", $phone);

        // Formatos válidos para Perú:
        // - 9 dígitos (móvil local): 987654321
        // - 11 dígitos con código país: 51987654321
        return (strlen($cleanPhone) === 9 &&
            str_starts_with($cleanPhone, "9")) ||
            (strlen($cleanPhone) === 11 && str_starts_with($cleanPhone, "519"));
    }

    /**
     * Obtiene el número formateado para mostrar al usuario
     *
     * @param string $phone Número telefónico
     * @return string Número formateado para display (+51 987 654 321)
     */
    public static function formatPhoneForDisplay(string $phone): string
    {
        $formatted = self::formatPhoneNumber($phone);

        if (strlen($formatted) === 11 && str_starts_with($formatted, "51")) {
            // Formato: +51 987 654 321
            return "+51 " .
                substr($formatted, 2, 3) .
                " " .
                substr($formatted, 5, 3) .
                " " .
                substr($formatted, 8, 3);
        }

        return $phone; // Fallback
    }

    /**
     * Log de WhatsApp (para compatibilidad con código existente)
     *
     * @param string $phone Teléfono destinatario
     * @param string $message Mensaje
     */
    public static function send(string $phone, string $message): void
    {
        Log::info("[WhatsApp] Message generated", [
            "to" => self::formatPhoneForDisplay($phone),
            "formatted_to" => self::formatPhoneNumber($phone),
            "message_length" => strlen($message),
            "url" => self::generateUrl($phone, $message),
        ]);
    }

    /**
     * Obtiene estadísticas de uso de WhatsApp
     *
     * @param \Carbon\Carbon|null $from Fecha desde
     * @param \Carbon\Carbon|null $to Fecha hasta
     * @return array Estadísticas de mensajes generados
     */
    public static function getUsageStats(
        ?\Carbon\Carbon $from = null,
        ?\Carbon\Carbon $to = null,
    ): array {
        // Esta funcionalidad se implementará cuando se agregue tracking de URLs
        return [
            "period" => [
                "from" => $from?->format("Y-m-d") ?? "N/A",
                "to" => $to?->format("Y-m-d") ?? "N/A",
            ],
            "total_urls_generated" => 0,
            "unique_stores" => 0,
            "orders_with_whatsapp" => 0,
            "note" => "Estadísticas disponibles en futuras versiones",
        ];
    }
}
