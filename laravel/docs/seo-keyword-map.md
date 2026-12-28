# English semantic keyword map (European market)

Practical keyword groups for meowmatrix.eu. Use for titles, meta descriptions, H2s, and internal links. Prefer natural phrasing over exact-match stuffing.

## Page → keyword groups

| Page | Primary intent | Supporting terms |
|------|----------------|------------------|
| `/` Home | web development agency Europe; Ukrainian product studio EU | strategy design development Europe; Laravel Vue React Next Nuxt |
| `/services` | custom web development Europe; e-commerce development EU | platforms UX/UI technical SEO; full-stack agency |
| `/services/{slug}` | service-specific (e.g. e-commerce, Laravel platforms) | delivery process; stack; related child services |
| `/cases` | European web case studies; product portfolio | SaaS nonprofit commerce platforms |
| `/cases/{slug}` | case outcome + industry | technologies; similar services; related articles |
| `/blog` | web development insights Europe | UX conversion SEO architecture guides |
| `/blog/{slug}` | article topic keywords from meta_keywords | link to matching services + cases |
| `/how-we-work` | product delivery process | discovery design build launch |
| `/faq` | working with a Ukrainian studio from Europe | pricing timelines collaboration |
| `/brief` | project brief / start a project | consultation; contact |

## Internal linking rules

1. Every service page links to 2–3 related cases and 2–3 blog posts.
2. Every case links to relevant services and 1–2 articles.
3. Every blog article links to services, cases, and related posts (related-content block).
4. Breadcrumbs on services, cases, and blog (with BreadcrumbList JSON-LD).
5. FAQ blocks with FAQPage schema on home (subset), FAQ page, services, and blog articles.

## On-page HTML checklist

- One H1 per page
- Logical H2 / H3 hierarchy
- Short paragraphs and lists
- Clean HTML (no Word inline styles)
- Unique `<title>` + meta description
- Canonical URL + hreflang en / uk / x-default
- Open Graph + Twitter card (business-card preview)
- Organization JSON-LD sitewide

## Technical

- `robots.txt` → Allow `/`, Disallow `/admin`, Sitemap absolute URL
- `sitemap.xml` → home, services (+ children), cases, blog posts, team, legal (short_open_tag-safe Blade)
- `GOOGLE_SITE_VERIFICATION` env → Search Console meta tag
