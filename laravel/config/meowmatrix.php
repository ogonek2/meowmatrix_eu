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

    /**
     * Content languages available on every public market host.
     * Default locale per market has no URL prefix (preserves existing paths).
     */
    'locales' => ['en', 'pl', 'nl', 'sv'],

    /**
     * Country / region hosts. Shared EU database; content filtered by markets JSON
     * where set. Each host exposes en/pl/nl/sv with a market default_locale.
     */
    'markets' => [
        'eu' => [
            'code' => 'eu',
            'host' => env('CANONICAL_HOST', 'meowmatrix.eu'),
            'label' => 'Europe',
            'short_label' => 'EU',
            'default_locale' => 'en',
            'hreflang' => 'en',
            'og_locale' => 'en_GB',
            'currency' => 'EUR',
            'currency_label' => 'euro (EUR)',
            'payments' => ['Cards', 'SEPA', 'local methods by market'],
            'delivery' => ['Carrier APIs by destination market'],
            'marketplaces' => ['Own storefront first; marketplaces as a channel'],
            'copy' => [
                'home_eyebrow' => 'European web & product studio',
                'home_lede' => 'Strategy, design and development in one orbit. A Ukrainian team working with European product teams to ship websites, platforms and launch materials that convert and age well.',
                'home_title' => 'Web Development Agency in Europe | MEOWMATRIX',
                'home_description' => 'Ukrainian product studio working with European teams on e-commerce, web platforms, and growth-ready applications with Laravel, Vue, React, Next.js, and Nuxt.',
            ],
        ],
        'pl' => [
            'code' => 'pl',
            'host' => env('MARKET_HOST_PL', 'pl.meowmatrix.eu'),
            'label' => 'Poland',
            'short_label' => 'PL',
            'default_locale' => 'pl',
            'hreflang' => 'pl',
            'og_locale' => 'pl_PL',
            'currency' => 'PLN',
            'currency_label' => 'złoty (PLN)',
            'payments' => ['BLIK', 'cards', 'PayU / Przelewy24-style gateways', 'deferred where relevant'],
            'delivery' => ['Parcel lockers (Paczkomaty)', 'courier APIs', 'pickup points'],
            'marketplaces' => ['Allegro alongside your own store', 'own D2C storefront'],
            'copy' => [
                'home_eyebrow' => 'Web studio for the Polish market',
                'home_lede' => 'We design and build stores and product sites for brands selling in Poland — with BLIK checkout, parcel lockers, and room to grow beside Allegro.',
                'home_title' => 'Web Development for Poland | MEOWMATRIX',
                'home_description' => 'E-commerce, portals and marketing sites for Poland: BLIK, parcel lockers, Allegro-aware storefronts, and clear English collaboration with a Ukrainian product studio.',
            ],
        ],
        'nl' => [
            'code' => 'nl',
            'host' => env('MARKET_HOST_NL', 'nl.meowmatrix.eu'),
            'label' => 'Netherlands',
            'short_label' => 'NL',
            'default_locale' => 'nl',
            'hreflang' => 'nl',
            'og_locale' => 'nl_NL',
            'currency' => 'EUR',
            'currency_label' => 'euro (EUR)',
            'payments' => ['iDEAL', 'Wero transition awareness', 'cards', 'BNPL where relevant'],
            'delivery' => ['Dutch carriers', 'EU cross-border shipping options'],
            'marketplaces' => ['Own storefront', 'Bol.com as a channel when relevant'],
            'copy' => [
                'home_eyebrow' => 'Web studio for the Dutch market',
                'home_lede' => 'We build sites and stores for Dutch teams and foundations — iDEAL-ready checkout, clear multilingual pages, and accessibility treated as part of the craft.',
                'home_title' => 'Web Development for the Netherlands | MEOWMATRIX',
                'home_description' => 'E-commerce, donation platforms and product sites for Dutch and EU audiences — iDEAL and Wero-aware checkout, multilingual UX, Laravel delivery.',
            ],
        ],
        'ie' => [
            'code' => 'ie',
            'host' => env('MARKET_HOST_IE', 'ie.meowmatrix.eu'),
            'label' => 'Ireland',
            'short_label' => 'IE',
            'default_locale' => 'en',
            'hreflang' => 'en-IE',
            'og_locale' => 'en_IE',
            'currency' => 'EUR',
            'currency_label' => 'euro (EUR)',
            'payments' => ['Cards', 'Stripe-class gateways', 'EUR checkout; GBP awareness for UK sales'],
            'delivery' => ['Ireland domestic', 'UK + EU cross-border shipping patterns'],
            'marketplaces' => ['Own storefront', 'Google Shopping / comparison channels'],
            'copy' => [
                'home_eyebrow' => 'Web studio for Irish businesses',
                'home_lede' => 'We partner with Irish companies selling at home and into the UK and EU — practical checkout, clear delivery options, and storefronts your team can keep updating.',
                'home_title' => 'Web Development for Ireland | MEOWMATRIX',
                'home_description' => 'Custom websites and e-commerce for Irish teams selling in Ireland, the UK and the EU — English collaboration with a Ukrainian product studio.',
            ],
        ],
        'se' => [
            'code' => 'se',
            'host' => env('MARKET_HOST_SE', 'se.meowmatrix.eu'),
            'label' => 'Sweden',
            'short_label' => 'SE',
            'default_locale' => 'sv',
            'hreflang' => 'sv',
            'og_locale' => 'sv_SE',
            'currency' => 'SEK',
            'currency_label' => 'krona (SEK)',
            'payments' => ['Swish', 'invoice / buy-now-pay-later patterns', 'cards'],
            'delivery' => ['Swedish carriers', 'Nordic delivery options'],
            'marketplaces' => ['Own storefront', 'Nordic channel strategy'],
            'copy' => [
                'home_eyebrow' => 'Web studio for the Swedish market',
                'home_lede' => 'We build commerce and B2B portals for companies selling in Sweden and across the Nordics — Swish and invoice checkout, sensible delivery choice, SEK-aware operations.',
                'home_title' => 'Web Development for Sweden | MEOWMATRIX',
                'home_description' => 'E-commerce and B2B portals for Swedish and Nordic markets — Swish, invoice payments, delivery options, Laravel delivery.',
            ],
        ],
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
