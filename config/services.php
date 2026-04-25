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
    
    'thestatsapi' => [
    'base_url' => env('THESTATSAPI_BASE_URL', 'https://api.thestatsapi.com/api'),
    'key' => env('THESTATSAPI_KEY'),
    'rate_limit_per_minute' => env('THESTATSAPI_RATE_LIMIT_PER_MINUTE', 30),
    'sleep_on_rate_limit_seconds' => env('THESTATSAPI_SLEEP_ON_RATE_LIMIT_SECONDS', 60),
],

];
