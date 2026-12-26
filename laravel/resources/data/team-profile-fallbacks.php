<?php

/**
 * Read-only English fallbacks translated from meowmatrix.digital public team pages.
 * Never written to the database. CMS values win unless noted in TeamProfilePresenter.
 *
 * @return array<string, array<string, mixed>>
 */
return [
    'andrii-kortaev' => [
        'introduction' => 'Full-stack developer with 8+ years of experience building websites, web services, and business applications — from compact online stores to large industrial systems.',
        'bio_html' => <<<'HTML'
<p>I am a full-stack developer with more than eight years of experience. I create and grow websites, web services, and business applications of any complexity — from small online stores to large industrial systems.</p>
<p>Over the years I have worked on many project types: ecommerce stores and sales platforms, accounting and business-process automation, equipment monitoring services, and laboratory and warehouse systems. I enjoy building products from scratch and equally enjoy taking apart an existing system — finding weak points, speeding it up, and making it easier for people to use.</p>
<p>I dig into a client’s goals quickly, propose simple and reliable solutions, and ship work that teams can rely on every day.</p>
HTML,
        'technologies' => [
            'Laravel',
            'Yii2',
            'Symfony',
            'PHP',
            'PostgreSQL',
            'MySQL',
            'TimescaleDB',
            'Redis',
            'DynamoDB',
            'Elasticsearch',
            'React',
            'Vue.js',
            'AWS',
            'Docker',
            'Git',
            'Magento',
            'PrestaShop',
            'REST API',
        ],
        'experience_years' => 8,
        'seniority_level' => 'middle',
        'work_format' => 'hybrid',
        'english_level' => 'B1',
        'photo_focus' => ['x' => 50, 'y' => 14, 'zoom' => 1.38],
    ],

    'antoshchuk-sofiya' => [
        'introduction' => null,
        'bio_html' => null,
        'technologies' => [],
        'experience_years' => 2,
        'seniority_level' => 'junior',
        'work_format' => 'hybrid',
        'english_level' => 'B2',
        'location' => 'Kyiv, Ukraine',
        'timezone' => 'Europe/Kyiv',
        'photo_focus' => ['x' => 48, 'y' => 16, 'zoom' => 1.55],
    ],

    'arkadii-nechyporenko' => [
        'introduction' => 'A next-generation marketer who combines analytical thinking, strategic vision, and a systems approach to business growth. In the team he is responsible not only for marketing, but for designing a complete digital ecosystem — Meowmatrix Digital Architecture.',
        'bio_html' => <<<'HTML'
<p><strong>Marketer / Architect of Meowmatrix Digital Architecture</strong></p>
<p>I treat marketing as a system, not a pile of separate tools. Launching ads or shipping a website is not enough on its own — what matters is building logic that reliably delivers results.</p>
<p>At Meowmatrix Digital I design Digital Architecture: the business working as one mechanism, from the first customer touch to a repeat purchase. Website, advertising, content, and CRM should be connected and reinforce each other.</p>
<p>I always start with analysis: where the business is losing money, where growth opportunities sit, and what can be optimized. Then I build a structure that can scale without chaos.</p>
<p>My approach is systems over random decisions, numbers over guesses, and efficiency over busywork. I do not work from templates, because every business is unique. My job is to create a system that produces predictable results and grows with the company.</p>
<p>My goal is for marketing to stop being a cost center and become a clear, manageable growth instrument.</p>
HTML,
        'technologies' => [],
        'seniority_level' => 'middle',
        'work_format' => 'office',
        'photo_focus' => ['x' => 52, 'y' => 14, 'zoom' => 1.5],
    ],

    'artem-havriliuk' => [
        'introduction' => 'CEO and digital strategist with experience launching and growing digital products and web projects. Focused on digital strategy, web platforms, CRM systems, and ecommerce — combining business thinking with technical expertise.',
        'bio_html' => <<<'HTML'
<p>I am a CEO and digital strategist specializing in creating, launching, and growing digital products and web platforms. I have led full-cycle digital projects — from shaping the idea and business model through development, launch, and scaling.</p>
<p>My core focus is digital strategy, web services, CRM systems, corporate websites, and ecommerce platforms. I combine a strategic view of product growth with an understanding of technical delivery, so I can lead development teams and ship competitive digital solutions.</p>
<p>I bring hands-on experience in web development, IT project management, online services, and digital marketing. I work on products that help businesses automate processes, increase sales, and engage customers in digital channels.</p>
<p>My work centers on building company digital infrastructure, optimizing business processes with technology, and launching scalable web platforms.</p>
HTML,
        'technologies' => [
            'Laravel',
            'Vue.js',
            'Tailwind CSS',
            'Python',
            'JavaScript',
            'SEO',
            'Native.js',
            'PHP',
            'UI/UX Design',
        ],
        'experience_years' => 7,
        'seniority_level' => 'senior',
        'work_format' => 'office',
        'instagram_url' => 'https://www.instagram.com/artem.havriliuk',
        'photo_focus' => ['x' => 52, 'y' => 12, 'zoom' => 1.72],
    ],

    // Public detail pages do not exist on the main site for these three — photo focus only.
    'viktor-lieskov' => [
        'photo_focus' => ['x' => 50, 'y' => 16, 'zoom' => 2.2],
    ],
    'vladyslav-fenchenko' => [
        'photo_focus' => ['x' => 50, 'y' => 14, 'zoom' => 1.65],
    ],
    'dmytro-pozniakov' => [
        'photo_focus' => ['x' => 49, 'y' => 14, 'zoom' => 1.8],
    ],
];
