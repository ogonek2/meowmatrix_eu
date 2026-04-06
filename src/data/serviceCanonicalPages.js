export const serviceCanonicalPages = [
  {
    slug: 'ecommerce-development',
    categoryId: 'ecommerce',
    title: 'E-commerce Development Services',
    hero:
      'Custom e-commerce and online store development in Europe: scalable architecture, conversion-focused UX, and integrations.',
    summary:
      'We design and develop high-performance online stores, marketplaces, and B2B commerce platforms with Laravel, Vue, Next.js, and Nuxt.',
    valuePoints: [
      'Conversion-focused product, category, and checkout UX',
      'Custom business logic for B2C, B2B, and multi-vendor models',
      'SEO-ready architecture for scale and long-term growth',
    ],
    deliverables: [
      'Information architecture and commerce flow map',
      'Custom storefront and admin panel development',
      'Payments, shipping, taxes, and notification setup',
      'Analytics events and conversion tracking',
      'Launch plan with SEO-safe migration checklist',
    ],
    process: [
      { step: 'Discovery', text: 'Business model, catalogue logic, and conversion goals.' },
      { step: 'Architecture', text: 'Data model, integrations, checkout flow, and security baseline.' },
      { step: 'Implementation', text: 'Frontend + backend development with QA and performance checks.' },
      { step: 'Launch & growth', text: 'Go-live support, tracking calibration, and iterative improvements.' },
    ],
    faq: [
      {
        q: 'Can you migrate from Shopify / WooCommerce without SEO loss?',
        a: 'Yes. We plan URL mapping, redirects, metadata transfer, and phased launch to preserve rankings.',
      },
      {
        q: 'Do you build B2B pricing and approval flows?',
        a: 'Yes. We implement tiered pricing, quote requests, user roles, and custom approval workflows.',
      },
      {
        q: 'Can we start with MVP and scale later?',
        a: 'Absolutely. We prioritize revenue-critical scope first and design architecture for growth.',
      },
    ],
    stack: ['Laravel', 'Vue', 'Next.js', 'Nuxt', 'Stripe', 'GA4'],
    meta: {
      title: 'E-commerce Development Agency | Custom Online Stores',
      description:
        'Custom e-commerce development services: online stores, marketplaces, B2B portals, checkout and payment integrations, SEO-ready architecture.',
      keywords:
        'ecommerce development agency, custom online store development, laravel ecommerce, b2b ecommerce platform, marketplace development, headless ecommerce',
      canonical: '/services/ecommerce-development',
    },
    semantic: {
      transactional: [
        'ecommerce development agency',
        'custom online store development',
        'b2b ecommerce development',
        'marketplace development company',
        'headless ecommerce development services',
      ],
      informational: [
        'how to build a custom ecommerce website',
        'shopify vs custom ecommerce platform',
        'b2b ecommerce platform requirements',
        'ecommerce checkout optimization guide',
      ],
      supporting: [
        'laravel ecommerce development',
        'vue ecommerce frontend',
        'payment gateway integration stripe',
        'technical seo for ecommerce',
      ],
    },
  },
  {
    slug: 'web-platform-development',
    categoryId: 'platforms',
    title: 'Web Platform & Application Development',
    hero:
      'Build scalable web platforms, SaaS products, dashboards, and internal tools with robust backend architecture.',
    summary:
      'From MVP to production-grade products, we deliver secure, maintainable, and growth-ready web applications.',
    valuePoints: [
      'Scalable architecture for product growth',
      'Reliable API and role-based access control',
      'Clear UX for teams and external users',
    ],
    deliverables: [
      'Product scope and feature prioritization',
      'Core platform modules and dashboard interfaces',
      'API layer, auth, permissions, and background jobs',
      'Admin tooling and reporting',
      'Release and iteration roadmap',
    ],
    process: [
      { step: 'Product discovery', text: 'Clarify target users, KPIs, and launch scope.' },
      { step: 'System design', text: 'Define entities, integrations, and technical boundaries.' },
      { step: 'Build cycles', text: 'Ship in milestones with QA and stakeholder feedback.' },
      { step: 'Stabilize', text: 'Performance tuning, observability, and support plan.' },
    ],
    faq: [
      {
        q: 'Do you build internal tools as well as client-facing platforms?',
        a: 'Yes. We build both operational tools and customer products, often sharing the same backend.',
      },
      {
        q: 'Can you integrate external APIs and legacy systems?',
        a: 'Yes. We build stable adapters and queue-based sync where real-time integration is not possible.',
      },
      {
        q: 'What if product requirements change during development?',
        a: 'We use milestone planning and reprioritize scope without losing control over delivery.',
      },
    ],
    stack: ['Laravel', 'Vue', 'React', 'PostgreSQL', 'Redis', 'REST/GraphQL'],
    meta: {
      title: 'Web Platform Development Services | SaaS & Dashboards',
      description:
        'Custom web platform development for SaaS products, dashboards, internal tools, and API-driven applications with Laravel and modern front-end.',
      keywords:
        'web platform development, saas development agency, custom web application development, dashboard development, api backend development',
      canonical: '/services/web-platform-development',
    },
    semantic: {
      transactional: [
        'custom web platform development',
        'saas product development agency',
        'dashboard web app development',
        'api backend development services',
        'mvp web application development',
      ],
      informational: [
        'how to estimate saas development cost',
        'mvp roadmap for web application',
        'web app architecture best practices',
        'how to choose backend for saas',
      ],
      supporting: [
        'laravel api development',
        'role based access web app',
        'admin panel development',
        'product analytics integration',
      ],
    },
  },
  {
    slug: 'frontend-fullstack-development',
    categoryId: 'frontend',
    title: 'Front-end & Full-stack Development',
    hero:
      'Modern front-end and full-stack development with Vue, React, Next.js, Nuxt, and Laravel.',
    summary:
      'We craft fast, maintainable interfaces and full-stack systems optimized for UX, SEO, and long-term product growth.',
    valuePoints: [
      'Fast, accessible UI with modern component architecture',
      'SEO-friendly SSR/SSG where needed',
      'Unified full-stack delivery with clear ownership',
    ],
    deliverables: [
      'Frontend architecture and UI component strategy',
      'Design system integration and reusable patterns',
      'SSR/SSG implementation for SEO pages',
      'Backend integration and API contracts',
      'Performance optimization and CWV improvements',
    ],
    process: [
      { step: 'Frontend audit', text: 'Assess UX, performance, and technical debt.' },
      { step: 'Architecture', text: 'Choose Vue/React/Next/Nuxt by product goals.' },
      { step: 'Delivery', text: 'Implement features in vertical slices with QA.' },
      { step: 'Optimization', text: 'Improve loading, rendering, and interaction metrics.' },
    ],
    faq: [
      {
        q: 'How do you choose between Vue, React, Next.js, and Nuxt?',
        a: 'Based on SEO, product complexity, team skills, and long-term maintenance strategy.',
      },
      {
        q: 'Can you work with existing codebases?',
        a: 'Yes. We can refactor incrementally and improve architecture without full rewrite.',
      },
      {
        q: 'Do you provide full-stack teams?',
        a: 'Yes. We provide frontend, backend, and product collaboration in one workflow.',
      },
    ],
    stack: ['Vue 3', 'React', 'Next.js', 'Nuxt 3', 'Laravel', 'TypeScript'],
    meta: {
      title: 'Vue, React, Next.js, Nuxt & Laravel Development',
      description:
        'Front-end and full-stack development services with Vue, React, Next.js, Nuxt, and Laravel. SEO-ready, scalable and maintainable architecture.',
      keywords:
        'vue js development company, react development agency, next js development services, nuxt development agency, laravel full stack development',
      canonical: '/services/frontend-fullstack-development',
    },
    semantic: {
      transactional: [
        'vue js development company',
        'react next js development agency',
        'nuxt development services',
        'laravel full stack development company',
        'frontend development services europe',
      ],
      informational: [
        'vue vs react for business web apps',
        'next js seo benefits',
        'nuxt vs next comparison',
        'how to choose full stack for web product',
      ],
      supporting: [
        'component library development',
        'design system implementation',
        'core web vitals optimization frontend',
        'typescript frontend architecture',
      ],
    },
  },
  {
    slug: 'design-ux-services',
    categoryId: 'design-ux',
    title: 'UX/UI Design for Web Products',
    hero:
      'User-centered UX/UI design for e-commerce and web platforms: clear information architecture and conversion-focused interfaces.',
    summary:
      'We design product flows, interfaces, and design systems that support usability, accessibility, and business goals.',
    valuePoints: [
      'Clear UX for complex products and e-commerce journeys',
      'Visual consistency via design systems',
      'Conversion-aware interface decisions',
    ],
    deliverables: [
      'User flows, IA, and wireframes',
      'UI kits and high-fidelity screens in Figma',
      'Design tokens and handoff specs',
      'Checkout and funnel optimization recommendations',
      'Accessibility and usability review',
    ],
    process: [
      { step: 'Research', text: 'Collect business goals, audience pain points, and benchmarks.' },
      { step: 'Structure', text: 'Build flows and IA before visual detail.' },
      { step: 'Visual design', text: 'Create scalable UI language and key pages.' },
      { step: 'Handoff', text: 'Prepare specs for fast and predictable implementation.' },
    ],
    faq: [
      {
        q: 'Can you redesign only part of our product?',
        a: 'Yes. We often start from high-impact flows and expand to full system gradually.',
      },
      {
        q: 'Do you run UX audits?',
        a: 'Yes. We audit usability, conversion friction, and accessibility issues with actionable fixes.',
      },
      {
        q: 'Will developers get clear handoff?',
        a: 'Yes. We provide components, states, spacing rules, and interaction notes.',
      },
    ],
    stack: ['Figma', 'Design tokens', 'UX research', 'Accessibility', 'Conversion analytics'],
    meta: {
      title: 'UX/UI Design Services for Web Platforms & E-commerce',
      description:
        'UX and UI design services: information architecture, wireframes, design systems, and conversion optimization for digital products.',
      keywords:
        'ux ui design services, ecommerce ux design, web app ui design, information architecture services, conversion focused design',
      canonical: '/services/design-ux-services',
    },
    semantic: {
      transactional: [
        'ux ui design services for web app',
        'ecommerce ux design agency',
        'product interface design services',
        'design system creation services',
      ],
      informational: [
        'what is information architecture in ux',
        'how to improve ecommerce conversion ux',
        'wireframe to ui process',
        'accessibility checklist for product design',
      ],
      supporting: [
        'figma design system',
        'ux audit ecommerce',
        'checkout ux optimization',
        'design handoff for development',
      ],
    },
  },
  {
    slug: 'support-seo-growth',
    categoryId: 'support',
    title: 'Support, Technical SEO & Growth',
    hero:
      'Technical support, SEO improvements, and performance optimization to keep your product visible and stable.',
    summary:
      'We provide maintenance, technical SEO, analytics, and ongoing growth iterations for websites and web platforms.',
    valuePoints: [
      'Technical SEO and performance improvements that impact rankings',
      'Stable maintenance and release hygiene',
      'Measurement setup for data-driven decisions',
    ],
    deliverables: [
      'Technical SEO audit and implementation backlog',
      'Performance optimization roadmap (CWV-focused)',
      'GA4/GTM setup with conversion events',
      'Maintenance process and monitoring baseline',
      'Monthly growth and optimization recommendations',
    ],
    process: [
      { step: 'Audit', text: 'Assess indexing, performance, tracking, and technical debt.' },
      { step: 'Prioritization', text: 'Focus on fixes with highest traffic and conversion impact.' },
      { step: 'Implementation', text: 'Ship SEO/performance/tracking improvements in iterations.' },
      { step: 'Reporting', text: 'Review metrics and plan next optimization cycle.' },
    ],
    faq: [
      {
        q: 'Do you work only on sites you built?',
        a: 'No. We support existing projects and can onboard legacy stacks after a short audit.',
      },
      {
        q: 'Can you improve Core Web Vitals without redesign?',
        a: 'In most cases yes. We optimize assets, rendering, scripts, and server behavior first.',
      },
      {
        q: 'Do you set up full analytics tracking?',
        a: 'Yes. We implement GA4/GTM events, funnels, and conversion goals with clear naming.',
      },
    ],
    stack: ['Technical SEO', 'Lighthouse', 'GA4', 'GTM', 'Laravel', 'Nuxt/Next'],
    meta: {
      title: 'Technical SEO, Support & Website Growth Services',
      description:
        'Website support and growth services: technical SEO, Core Web Vitals, maintenance, analytics tracking, and ongoing optimization.',
      keywords:
        'technical seo services, website maintenance support, core web vitals optimization, ga4 tracking setup, website growth optimization',
      canonical: '/services/support-seo-growth',
    },
    semantic: {
      transactional: [
        'technical seo services',
        'website maintenance and support',
        'core web vitals optimization service',
        'ga4 tracking setup service',
        'ongoing website optimization agency',
      ],
      informational: [
        'how to improve core web vitals',
        'technical seo checklist for web apps',
        'what is ga4 conversion tracking',
        'website maintenance plan template',
      ],
      supporting: [
        'lighthouse performance optimization',
        'indexing and crawl optimization',
        'conversion event tracking',
        'seo friendly site architecture',
      ],
    },
  },
]

export function getServiceCanonicalBySlug(slug) {
  return serviceCanonicalPages.find((page) => page.slug === slug)
}
