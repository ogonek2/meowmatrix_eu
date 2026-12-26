# Deploying MEOWMATRIX EU (Laravel)

## Important isolation rules

- Create a **new** MySQL database (or use SQLite).  
  **Do not** connect this app to `hp531495_meowmatrix` (digital site + CRM).
- Editing EU content in `/admin` must never affect meowmatrix.digital or crm.meowmatrix.digital.
- The main CRM repository is not modified by this project.

## Shared hosting (ukraine.com.ua)

1. Create DB + user for EU only.
2. Upload `laravel/` (or git pull) and set the domain / subdomain document root to `laravel/public`.
3. Copy `.env.example` → `.env`, set production values (see README).
4. `composer install --no-dev --optimize-autoloader`
5. `php artisan key:generate` (first time)
6. `php artisan migrate --force`
7. `php artisan db:seed --force` (idempotent English content)
8. `php artisan admin:create` (interactive admin password)
9. `php artisan storage:link`
10. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
11. If Node is unavailable on the host, deploy the committed `public/build` assets from CI/local `npm run build`.
12. Keep the old Vue `dist` as rollback for at least one release cycle.
13. Prefer `new.meowmatrix.eu` with `noindex` before switching apex.

## robots.txt (dynamic route)

`robots.txt` is served by Laravel (`GET /robots.txt` → `RobotsController`), not a static file under `public/`.

On hosts where a **static** `public/robots.txt` already exists (current live EU deploy), Apache/nginx will serve that file **before** Laravel. After deploy:

1. **Remove** `laravel/public/robots.txt` on the server (or replace it with a redirect), so the dynamic route wins.
2. Confirm `https://meowmatrix.eu/robots.txt` returns `Sitemap: https://meowmatrix.eu/sitemap.xml` (uses `SITE_URL`).
3. Confirm `https://meowmatrix.eu/sitemap.xml` starts with an XML declaration (short_open_tag-safe Blade) and lists services, cases, and blog posts.

Do **not** re-add a committed static `public/robots.txt` unless you intentionally want to bypass Laravel.

## Forms

Submissions are stored in `form_submissions` in the EU database first. Telegram is optional and best-effort. A failed Telegram call does not lose the lead.

## Media

Blog seeding (`BlogSeeder`) copies reachable remote images into `storage/app/public/blog/` and stores relative paths. If a download fails, the row keeps the remote URL so the page still renders.

Seeded service/portfolio rows may still reference CDN URLs. Optionally run:

```bash
php artisan cms:import-media
```

to copy assets into `storage/app/public`.

## Additive reseeding

`php artisan db:seed --force` (and `BlogSeeder` alone) **inserts missing `source_key` rows only**. Existing CMS edits are never overwritten. Safe to re-run against a populated live EU database after `migrate`.
