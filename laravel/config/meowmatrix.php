<?php

return [
    'site_url' => env('SITE_URL', env('APP_URL', 'https://meowmatrix.eu')),
    'site_name' => env('SITE_NAME', 'MEOWMATRIX'),
    /** Public company contact email (Google Workspace). Prefer site_settings.contact_email when set. */
    'contact_email' => env('CONTACT_EMAIL', 'office@honbadger.com'),
    'instagram_url' => env('INSTAGRAM_URL', 'https://www.instagram.com/meowmatrix.digital/'),
    'digital_url' => env('DIGITAL_SITE_URL', 'https://meowmatrix.digital'),
    'ua_site_url' => env('UA_SITE_URL', 'https://meowmatrix.com.ua'),

    /**
     * Separate EU CMS host. When set, /admin on the public site redirects here
     * and the admin UI is served at the CMS domain root. Leave empty for local
     * single-host /admin. Same EU database + storage for both hosts.
     */
    'cms_url' => env('CMS_URL', 'https://cms.meowmatrix.eu'),
    'cms_host' => env('CMS_HOST', ''),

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

    /** Google Search Console HTML meta verification token */
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),

    'cookie' => [
        'name' => 'mm_cookie_consent',
        'lifetime_days' => 180,
    ],

    /**
     * Practical English semantic keyword groups for the European market.
     * Mapped to pages in docs/seo-keyword-map.md and used for internal linking hints.
     */
    'seo_keywords' => [
        'home' => [
            'web development agency Europe',
            'Ukrainian web studio EU',
            'product design and development Europe',
        ],
        'services' => [
            'custom web development Europe',
            'e-commerce development EU',
            'Laravel Vue React Next.js agency',
            'technical SEO for European sites',
        ],
        'cases' => [
            'European web case studies',
            'e-commerce and platform portfolio',
            'nonprofit and SaaS websites',
        ],
        'blog' => [
            'web development insights Europe',
            'UX conversion and SEO guides',
            'architecture and full-stack articles',
        ],
        'how_we_work' => [
            'product delivery process',
            'discovery design build launch',
        ],
        'faq' => [
            'working with a Ukrainian studio from Europe',
            'project pricing and timelines FAQ',
        ],
    ],
];
