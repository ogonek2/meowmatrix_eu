<?php

return [
    'site_url' => env('SITE_URL', env('APP_URL', 'https://meowmatrix.eu')),
    'site_name' => env('SITE_NAME', 'MEOWMATRIX'),
    'contact_email' => env('CONTACT_EMAIL', 'office@meowmatrix.eu'),
    'telegram_manager' => env('TELEGRAM_MANAGER', 'https://t.me/meowmatrix_manager'),
    'instagram_url' => env('INSTAGRAM_URL', 'https://www.instagram.com/meowmatrix.digital/'),
    'digital_url' => env('DIGITAL_SITE_URL', 'https://meowmatrix.digital'),
    'ua_site_url' => env('UA_SITE_URL', 'https://meowmatrix.com.ua'),

    'hreflang' => [
        'en' => env('SITE_URL', 'https://meowmatrix.eu'),
        'uk' => env('DIGITAL_SITE_URL', 'https://meowmatrix.digital'),
        'x-default' => env('SITE_URL', 'https://meowmatrix.eu'),
    ],

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
        'ssl_verify' => filter_var(env('TELEGRAM_SSL_VERIFY', true), FILTER_VALIDATE_BOOL),
    ],

    'force_https' => filter_var(env('FORCE_HTTPS', true), FILTER_VALIDATE_BOOL),
    'canonical_host' => env('CANONICAL_HOST', 'meowmatrix.eu'),

    'analytics' => [
        'ga_id' => env('GA_MEASUREMENT_ID'),
    ],

    'cookie' => [
        'name' => 'mm_cookie_consent',
        'lifetime_days' => 180,
    ],
];
