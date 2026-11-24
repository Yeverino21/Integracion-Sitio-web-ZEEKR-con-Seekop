<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
     'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
        'hostname' => env('RECAPTCHA_HOSTNAME'),
    ],
    'respond' => [

        'zeekr' => [
            'plantilla' => env('RESPOND_PLANTILLA'),
            'etiqueta' => env('RESPOND_ETIQUETA'),
            'telefono_origen' => env('RESPOND_TELEFONO_ORIGEN_CFMOTO'),
            'channel' => env('RESPOND_CHANNEL_CFMOTO'),
            'userassign' => env('RESPOND_USERASSIGN_CFMOTO'),
            'token' => env('RESPOND_TOKEN'),
        ],
    
    ],

    /*
    |--------------------------------------------------------------------------
    | Seekop (SICOP Consulting) - Envio de prospectos en formato ADF/JSON
    | Documentacion: SEEKOP JSON LECUMBERRI.pdf
    | source e id son OBLIGATORIOS para Seekop: se configuran aqui o en .env
    |--------------------------------------------------------------------------
    */
    'seekop' => [
        // 'dev' = endpoint de pruebas, 'prod' = endpoint de produccion
        'endpoint' => env('SEEKOP_ENDPOINT', 'https://api.sicopweb.com/adf/dev/json'),
        'api_key' => env('SEEKOP_API_KEY', 'NWQwZDNkZWU3OWM1ZGVjYTAzMTdhMWM1NTFhNDdlNTM='),
        // Obligatorio: identificador del proveedor (ej. AuditorFAME)
        'source' => env('SEEKOP_SOURCE', ''),
        // Obligatorio: dealerCode / dealerId del distribuidor
        'vendor_id' => env('SEEKOP_VENDOR_ID', ''),
        'vendor_name' => env('SEEKOP_VENDOR_NAME', 'ZEEKR Interlomas'),
        'provider_name' => env('SEEKOP_PROVIDER_NAME', 'José Carlos Hernández'),
        'make' => env('SEEKOP_MAKE', 'ZEEKR'),
    ],

];
