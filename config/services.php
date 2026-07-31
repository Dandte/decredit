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

    'evolution' => [
        'url' => env('EVOLUTION_API_URL', ''),
        'key' => env('EVOLUTION_API_KEY', ''),
        'instance' => env('EVOLUTION_INSTANCE', ''),
    ],

    'datacredito' => [
        'url' => env('DATACREDITO_API_URL', 'https://api.datacredito.com.co'),
        'key' => env('DATACREDITO_API_KEY'),
        'secret' => env('DATACREDITO_API_SECRET'),
        'simulated' => filter_var(env('DATACREDITO_SIMULATED', true), FILTER_VALIDATE_BOOLEAN),
    ],

    'veriff' => [
        'url' => env('VERIFF_BASE_URL', 'https://stationapi.veriff.com'),
        'key' => env('VERIFF_API_KEY'),
        'shared_secret' => env('VERIFF_SHARED_SECRET'),
        'callback_url' => env('VERIFF_CALLBACK_URL'),
        'simulated' => filter_var(env('VERIFF_SIMULATED', true), FILTER_VALIDATE_BOOLEAN),
    ],

    'enrollment' => [
        'url' => env('ENROLLMENT_API_URL'),
        'key' => env('ENROLLMENT_API_KEY'),
        'simulated' => filter_var(env('ENROLLMENT_SIMULATED', true), FILTER_VALIDATE_BOOLEAN),
    ],

];
