# MEOWMATRIX EU (Laravel)

Server-rendered English site for [meowmatrix.eu](https://meowmatrix.eu) with an **independent EU CMS** on [cms.meowmatrix.eu](https://cms.meowmatrix.eu) (same Laravel app + EU database; not the Ukrainian CRM).

Locally (empty `CMS_HOST`) the CMS stays at `/admin` on the same host. In production, set `CMS_HOST=cms.meowmatrix.eu` and point that subdomain at the same `laravel/public` docroot — see `docs/DEPLOYMENT.md`.

The legacy Vue SPA remains in the repository root and is untouched. This app lives only under `laravel/`.

## What this is

- Public Blade site (SEO metadata, Open Graph / Twitter cards, Organization JSON-LD, sitemap, robots.txt, canonical URLs, hreflang, real 404s, HTTPS/www redirects)
- Compact single-step contact modal (email + optional message) that fits small phone screens
- GDPR cookie banner with equal Accept / Reject
- Consultation + brief forms saved to the **EU database first**, then optional Telegram notify
- Content CMS for services, portfolio/cases, blog, team, testimonials, FAQ, media uploads, form inbox (production host: `cms.meowmatrix.eu`)
- Separate SQLite or MySQL database — **not** the shared `hp531495_meowmatrix` CRM/digital DB
- English keyword map: `docs/seo-keyword-map.md`

## Requirements

- PHP 8.2+
- Composer
- Node.js 20+ (build assets once; no persistent Node process in production)
- MySQL **or** SQLite
- Writable `storage/` and `bootstrap/cache/`

## Local setup

```bash
cd laravel
cp .env.example .env
php artisan key:generate
# SQLite is default:
touch database/database.sqlite
php artisan migrate
php artisan db:seed
php artisan admin:create --email=you@example.com --name="EU Admin"
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Admin: `http://localhost:8000/admin/login`

Optional: copy remote CDN images into local storage after seeding:

```bash
php artisan cms:import-media
```

## Production (ukraine.com.ua shared hosting)

1. Create a **new** MySQL database and user (do not reuse the digital/CRM database).
2. Upload the `laravel/` app (or deploy from git) outside the web root if possible.
3. Point the domain document root to `laravel/public`.
4. Copy `.env.example` → `.env` on the server and set:
   - `APP_ENV=production`, `APP_DEBUG=false`
   - `APP_URL` / `SITE_URL=https://meowmatrix.eu`
   - `CMS_URL=https://cms.meowmatrix.eu`, `CMS_HOST=cms.meowmatrix.eu`
   - `CANONICAL_HOST=meowmatrix.eu`, `FORCE_HTTPS=true`
   - `SESSION_DOMAIN=null`, `SESSION_SECURE_COOKIE=true`
   - MySQL credentials for the **EU-only** database (shared by site + CMS)
   - Optional `TELEGRAM_*` for staff notifications
   - Point subdomain `cms.meowmatrix.eu` at the **same** `laravel/public` docroot (symlink)
5. Run:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force   # first deploy only
php artisan migrate --force
php artisan db:seed --force        # idempotent content seed
php artisan admin:create           # interactive; do not put passwords in chat logs
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm ci && npm run build
```

6. Ensure `storage/` and `bootstrap/cache/` are writable by the web user.
7. Keep the old Vue `dist` as a rollback copy until you are confident.
8. Prefer a staging subdomain with `noindex` before switching the apex domain.

### Environment variables (important)

| Variable | Purpose |
|---|---|
| `DB_*` | EU CMS database only |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Optional seeder admin (prefer `admin:create`) — not the public contact address |
| `CONTACT_EMAIL` | Public company email (default `office@honbadger.com`; CMS `site_settings.contact_email` overrides when set) |
| `TELEGRAM_BOT_TOKEN` / `TELEGRAM_CHAT_ID` | Optional **staff** form notifications (not shown on the public site) |
| `SITE_URL` / `CANONICAL_HOST` | Canonical SEO URLs |
| `CMS_URL` / `CMS_HOST` | EU CMS subdomain (`CMS_HOST` empty = local `/admin`) |
| `GA_MEASUREMENT_ID` | Optional GA4 id; gtag only after cookie Accept (Consent Mode v2) |
| `GOOGLE_SITE_VERIFICATION` | Optional Google Search Console HTML meta token |

Never commit real secrets. Never deploy `.env` inside a publicly reachable folder other than values loaded by PHP.

## Content seeding

Seed JSON lives in `database/seeders/data/`. Services were imported once from the public CRM API (`/api/v1/services`), translated to English, and stored with `source_key` values like `crm-service-86`. Blog posts are additive English imports (`blog-posts-en.json`, `source_key` like `crm-blog-7`) with local media copies when reachable.

Re-running seeders **inserts missing rows only** and does not overwrite admin edits.

## Security notes

- Root Vue `.env.example` uses placeholders only (revoke any previously exposed Telegram token via BotFather).
- Vue postbuild no longer copies `.env*` into `dist/`.
- Laravel `public/.htaccess` blocks common sensitive filenames if the docroot is mis-set.

## Tests

```bash
cd laravel
php artisan test
```
