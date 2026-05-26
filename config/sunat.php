<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SUNAT Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración para integración con SUNAT (facturación electrónica).
    |
    */

    /*
    |--------------------------------------------------------------------------
    | OSE (Operador de Servicios Electrónicos) - Nubefact
    |--------------------------------------------------------------------------
    |
    | URL y credenciales por defecto del OSE.
    | Cada store puede tener sus propias credenciales.
    |
    */
    'nubefact_api_url' => env('SUNAT_NUBEFACT_API_URL', 'https://api.nubefact.com/api/v1'),

    'default_ose_token' => env('SUNAT_NUBEFACT_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Usuario SOL (Sistema de Emisión Electrónica)
    |--------------------------------------------------------------------------
    |
    | Usuario del certificado digital para firma.
    | Generalmente es el RUC + usuario SOL (ej: 20123456789MODDATOS)
    |
    */
    'sol_user' => env('SUNAT_SOL_USER', 'MODDATOS'),

    /*
    |--------------------------------------------------------------------------
    | Certificado Digital
    |--------------------------------------------------------------------------
    |
    | Contraseña por defecto del certificado digital (.pfx).
    | Cada store debe tener su propio certificado.
    |
    */
    'default_certificate_password' => env('SUNAT_CERTIFICATE_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Ambiente
    |--------------------------------------------------------------------------
    |
    | 'production' = Producción (SUNAT real)
    | 'beta' = Pruebas (SUNAT beta)
    | 'local' = Desarrollo (no envía a SUNAT)
    |
    */
    'environment' => env('SUNAT_ENVIRONMENT', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Series por defecto
    |--------------------------------------------------------------------------
    |
    | Serie por defecto para boletas (puede configurarse por store).
    |
    */
    'default_series' => env('SUNAT_DEFAULT_SERIES', 'B001'),
];

