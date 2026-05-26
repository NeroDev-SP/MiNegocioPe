<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración de límites de velocidad para prevenir abuso y spam.
    | Todos los límites son por tienda (store_id).
    |
    */

    /*
    |--------------------------------------------------------------------------
    | WhatsApp
    |--------------------------------------------------------------------------
    |
    | Límite de envíos de WhatsApp por hora.
    | Previene spam y costos excesivos.
    |
    */
    'whatsapp_per_hour' => env('RATE_LIMIT_WHATSAPP_PER_HOUR', 50),

    /*
    |--------------------------------------------------------------------------
    | Email
    |--------------------------------------------------------------------------
    |
    | Límite de envíos de email por hora.
    | Previene spam y bloqueos del proveedor.
    |
    */
    'email_per_hour' => env('RATE_LIMIT_EMAIL_PER_HOUR', 100),

    /*
    |--------------------------------------------------------------------------
    | SUNAT Reintentos
    |--------------------------------------------------------------------------
    |
    | Límite de reintentos a SUNAT por día.
    | Previene spam a SUNAT y bloqueos.
    |
    */
    'sunat_per_day' => env('RATE_LIMIT_SUNAT_PER_DAY', 100),

    /*
    |--------------------------------------------------------------------------
    | Reenvío Manual de Boletas
    |--------------------------------------------------------------------------
    |
    | Límite de reenvíos manuales por hora.
    | Previene abuso del botón de reenvío.
    |
    */
    'receipt_resend_per_hour' => env('RATE_LIMIT_RECEIPT_RESEND_PER_HOUR', 20),
];

