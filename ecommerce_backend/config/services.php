<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'printify' => [
        'token' => env('PRINTIFY_API_TOKEN', env('PRINTIFY_API_KEY', env('PRINTYFY_API_KEY'))),
        'base_url' => env('PRINTIFY_BASE_URL', env('PRINTYFY_BASE_URL', 'https://api.printify.com/v1/')),
        'shop_id' => env('PRINTIFY_SHOP_ID', env('SHOP_ID')),
        'currency' => env('PRINTIFY_CURRENCY', 'USD'),
        'dry_run' => filter_var(env('PRINTIFY_DRY_RUN', true), FILTER_VALIDATE_BOOL),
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

];
