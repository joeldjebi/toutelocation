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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'jeko' => [
        'api_url' => env('JEKO_API_URL', 'https://api.jeko.africa/partner_api'),
        'store_id' => env('MARCHANDID'), // Utilise la variable MARCHANDID existante
        'api_key_id' => env('JEKO_API_KEY_ID'), // ID de la clé API (header X-API-KEY-ID)
        'api_key' => env('JEKO_API_KEY'), // Clé API (header X-API-KEY)
        'device_id' => env('JEKO_DEVICE_ID'), // Optionnel. Sinon = IP de la machine qui fait l'appel (paymentDetails.data.deviceId)
    ],

    'balance' => [
        'min_amount' => env('BALANCE_MIN_AMOUNT', 1000), // Montant minimum de rechargement en FCFA
        'max_amount' => env('BALANCE_MAX_AMOUNT', 500000), // Montant maximum de rechargement en FCFA
        'min_balance_for_listing' => env('MIN_BALANCE_FOR_LISTING', 5000), // Balance minimum requise pour afficher les objets en FCFA
        'reservation_deduction_percent' => env('RESERVATION_DEDUCTION_PERCENT', 5), // Pourcentage du prix de location déduit de la balance à chaque confirmation de réservation (ex: 5 = 5%)
    ],

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o'),
    ],

    'mailjet' => [
        'api_key_public' => env('MAILJET_API_KEY_PUBLIC'),
        'api_key_private' => env('MAILJET_API_KEY_PRIVATE'),
        'from_email' => env('MAILJET_FROM_EMAIL', env('MAIL_FROM_ADDRESS', 'noreply@toutelocation.ci')),
        'from_name' => env('MAILJET_FROM_NAME', env('MAIL_FROM_NAME', 'Toute Location')),
    ],

];
