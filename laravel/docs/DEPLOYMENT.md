# Deploying MEOWMATRIX EU (Laravel)

## Important isolation rules

- Create a **new** MySQL database (or use SQLite).  
  **Do not** connect this app to `hp531495_meowmatrix` (digital site + CRM).
- Editing EU content in the CMS must never affect meowmatrix.digital or crm.meowmatrix.digital.
- The main CRM repository is not modified by this project.
- Public site and CMS share **one** EU Laravel app, **one** EU database, and **one** `storage/` tree.

## Hosts

| Host | Role |
|---|---|
| `https://meowmatrix.eu` | Public English site |
| `https://cms.meowmatrix.eu` | EU CMS admin (login / dashboard at `/`) |

`meowmatrix.eu/admin…` redirects permanently to the matching path on `cms.meowmatrix.eu` (prefix `/admin` removed). CMS edits appear on the public site immediately (same DB + media).

## Shared hosting (ukraine.com.ua) — preferred layout

Document root today: `/home/hp531495/meowmatrix.eu/www/public` → this app’s `laravel/public`.

### 1. Keep a single codebase and docroot

Point **both** the apex domain and the CMS subdomain at the **same** `laravel/public` directory (symlink the subdomain document root):

```bash
# Example — adjust panel paths if the subdomain uses a different folder name
ln -sfn /home/hp531495/meowmatrix.eu/www/public /home/hp531495/cms.meowmatrix.eu/www/public
```

In the Ukraine Host panel:

1. Create subdomain `cms.meowmatrix.eu`.
2. Set its document root to the **same** `…/meowmatrix.eu/www/public` (or the symlink above).
3. Issue SSL for `cms.meowmatrix.eu` (Let’s Encrypt).

Do **not** copy the Laravel app into a second tree — that would split the database/files.

### 2. Environment (`.env` on the server)

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://meowmatrix.eu
SITE_URL=https://meowmatrix.eu
CANONICAL_HOST=meowmatrix.eu
FORCE_HTTPS=true

CMS_URL=https://cms.meowmatrix.eu
CMS_HOST=cms.meowmatrix.eu

SESSION_DRIVER=database
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
```

- `SESSION_DOMAIN=null` keeps cookies **host-scoped** (public consent cookie on apex; admin session on `cms` only).
- Same `DB_*` as today’s EU CMS — do not create a second EU database.
- After changing env: `php artisan config:cache && php artisan route:cache && php artisan view:cache`

### 3. Standard artisan steps (if not already done)

```bash
cd /path/to/laravel
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Media stays in `storage/app/public` and is served as `/storage/...` on **both** hosts (shared docroot). Root-relative media URLs already work regardless of host.

### 4. Verify after DNS/SSL

1. `https://cms.meowmatrix.eu/` → login (or dashboard if already signed in).
2. `https://cms.meowmatrix.eu/robots.txt` → `Disallow: /`
3. Response header `X-Robots-Tag: noindex, nofollow, noarchive` on CMS pages.
4. `https://meowmatrix.eu/admin` → `301` → `https://cms.meowmatrix.eu/`
5. `https://meowmatrix.eu/admin/login` → `301` → `https://cms.meowmatrix.eu/login`
6. `https://meowmatrix.eu/` still renders the public site; edit a service in the CMS and confirm it updates on the apex.
7. `https://meowmatrix.eu/sitemap.xml` still starts with an XML declaration (short_open_tag-safe) and lists public URLs only.
8. `https://meowmatrix.eu/robots.txt` still disallows `/admin` and points `Sitemap:` at the apex.

## robots.txt (dynamic route)

`robots.txt` is served by Laravel (`GET /robots.txt`), not a static file under `public/`.

On hosts where a **static** `public/robots.txt` already exists, Apache will serve that file **before** Laravel. After deploy:

1. **Remove** `laravel/public/robots.txt` on the server so the dynamic route wins.
2. Confirm apex and CMS robots behaviour as above.

## Google Analytics 4

Set `GA_MEASUREMENT_ID=G-XXXXXXXX` in the **public** site `.env` (reads as `config('meowmatrix.analytics.ga_id')`). Leave empty to disable.

- Injected only from `layouts/site.blade.php` (never admin / CMS host).
- gtag loads only after `mm_cookie_consent=accepted` (returning visitors + `mm:cookies-accepted`).
- Consent Mode v2: advertising consents stay `denied`; `analytics_storage` granted after Accept.
- Optional `generate_lead` on successful forms — no personal fields.

After setting the ID: `php artisan config:clear` (or rebuild `config:cache`).

## Forms

Submissions are stored in `form_submissions` in the EU database first. Optional Telegram bot notify to staff (`TELEGRAM_BOT_TOKEN` / `TELEGRAM_CHAT_ID`) is internal only — not a public contact channel.

Yellow **callback banners** (`POST /callback`, type `callback`) reuse the same table. Visitor name + phone are columns; preferred messenger (`telegram` | `whatsapp` | `viber`) is stored in `payload.messenger`. **No migration required** — deploy code + `npm run build` (and clear/rebuild config/view/route caches if you use them).

## Public contact details (live EU CMS DB)

Public contact is **email + feedback form only** (`office@honbadger.com`). No company phone, Telegram, WhatsApp, or Viber links on the site.

### What the live CMS may already store

| Location | Key / column | Typical value after seed | Used by public site? |
| --- | --- | --- | --- |
| `site_settings` | `key = 'contact_email'` | JSON `{"value":"office@meowmatrix.eu"}` (older seeds) | Yes — `contact_email()` prefers this over `.env` |
| `site_settings` | `key = 'company_tagline'` | Marketing tagline | Not used for contact UI |
| `.env` / config | `CONTACT_EMAIL` | Fallback if the setting is missing | Yes (fallback) |
| `users.email` | Admin login | `ADMIN_EMAIL` | **Do not change** for this task |

Team member LinkedIn/GitHub/portfolio URLs are personal profiles, not company messengers. Form submission `phone` fields are visitor-provided, not company numbers.

### Safe targeted update (no reseed)

On the live EU app host (same DB for `meowmatrix.eu` and `cms.meowmatrix.eu`):

```bash
cd /path/to/laravel

# 1) Update only the contact_email setting (creates the row if missing)
php artisan tinker --execute="
\App\Models\SiteSetting::putValue('contact_email', ['value' => 'office@honbadger.com']);
echo \App\Models\SiteSetting::getValue('contact_email')['value'] ?? 'missing';
"

# 2) Align env fallback (optional but recommended)
# In .env: CONTACT_EMAIL=office@honbadger.com
php artisan config:clear
# If you use config:cache in production, rebuild it after editing .env:
# php artisan config:cache
```

Verify: homepage footer and `/privacy` show `office@honbadger.com`; page source Organization JSON-LD `email` / `contactPoint.email` match; no `t.me`, WhatsApp, Viber, or `tel:` company links in footer/header.

**Do not** run a full `db:seed` to “fix” contact — seeders skip existing keys and would leave stale values in place.

## Media

Blog seeding copies reachable remote images into `storage/app/public/blog/` when possible. Optional:

```bash
php artisan cms:import-media
```

## Additive reseeding

`php artisan db:seed --force` **inserts missing `source_key` rows only**. Existing CMS edits are never overwritten.

## Local development

Leave `CMS_HOST` empty so `/admin` stays on `php artisan serve` (same as before). Set `CMS_HOST` only when testing subdomain routing with a matching hosts-file entry.
