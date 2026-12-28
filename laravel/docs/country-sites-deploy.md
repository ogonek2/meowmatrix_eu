# Country sites (pl / nl / ie / se) — deploy guide

Do **not** run this from the agent environment against production. Owner deploys exact git commits.

## What this release adds

- English service rewrites for all **78** services (titles, leads, content, meta).
- Clean English service slugs + **301** redirects from old transliterated paths (no redirect chains).
- Four country hosts sharing the EU Laravel app + MySQL DB `hp531495_meowmatrixeu`:
  - `pl.meowmatrix.eu` — Poland
  - `nl.meowmatrix.eu` — Netherlands
  - `ie.meowmatrix.eu` — Ireland
  - `se.meowmatrix.eu` — Sweden
- Country switcher; preferred-host canonicals + reciprocal `hreflang` (`en`, `en-IE`, `pl`, `nl`, `sv`, `x-default`, optional `uk`); host-local sitemaps listing only that host’s owned locale.
- **12** demo / concept cases (3 per country), clearly labelled; **12** real cases unchanged.
- **8** market blog articles (2 per country), visible on that country host **and** the main EU site.
- CMS remains on `cms.meowmatrix.eu` only (not public on country hosts).

## DNS / hosting

Point each hostname at the **same** application document root as `meowmatrix.eu` (same PHP-FPM / Apache / nginx vhost or a shared alias):

| Host | Role |
|------|------|
| `meowmatrix.eu` | Main EU site |
| `www.meowmatrix.eu` | 301 → apex |
| `pl.meowmatrix.eu` | Poland market |
| `nl.meowmatrix.eu` | Netherlands market |
| `ie.meowmatrix.eu` | Ireland market |
| `se.meowmatrix.eu` | Sweden market |
| `cms.meowmatrix.eu` | EU CMS only |

TLS: cover all hosts (SAN cert or wildcard `*.meowmatrix.eu` + apex).

## Environment

Keep existing production `.env` values. Optional explicit hosts (defaults match production names):

```env
CANONICAL_HOST=meowmatrix.eu
SITE_URL=https://meowmatrix.eu
CMS_HOST=cms.meowmatrix.eu
CMS_URL=https://cms.meowmatrix.eu
MARKET_HOST_PL=pl.meowmatrix.eu
MARKET_HOST_NL=nl.meowmatrix.eu
MARKET_HOST_IE=ie.meowmatrix.eu
MARKET_HOST_SE=se.meowmatrix.eu
GA_MEASUREMENT_ID=G-DYW7XKFF52
```

No new secrets required for market routing.

## Database apply (idempotent)

After deploying code:

```bash
cd /path/to/laravel
php artisan migrate --force
php artisan meowmatrix:apply-eu-content-refresh
# optional preview:
php artisan meowmatrix:apply-eu-content-refresh --dry-run
php artisan cache:clear
php artisan view:clear
php artisan config:cache
```

Safe guarantees:

- Does **not** truncate tables or wipe `form_submissions`, media, team, or unrelated CMS edits.
- Services are **updated by `source_key`** (intentional EN rewrite + slug rename).
- Market blog articles are **insert-only** by `source_key` (re-runs skip existing rows).
- Demo cases are **upserted** by `source_key`: missing rows are created; existing seeded demos refresh image paths, demo labels, and concept copy (committed under `public/images/demos/`).
- Redirects are upserted; one-hop chains are collapsed to the final target.
- Country homepage intros live in `config/meowmatrix.php` (`markets.*.copy`) — deploy the code release for those copy fixes.

## Verify after deploy

1. `https://meowmatrix.eu/services/branding` (was `/services/brending`) — 200.
2. `https://meowmatrix.eu/services/brending` — 301 → `/services/branding`.
3. Each country host home shows local eyebrow/lede and country switcher.
4. `/cases` shows demo badges on demo cards; real cases unchanged.
5. `/blog` on main + country hosts lists the 8 market articles (markets include `eu` + country).
6. `/sitemap.xml` and `/robots.txt` use the **current** host; each sitemap lists only the locale that host owns for SEO (~¼ of the previous four-locale listing). Homepage `hreflang` has one URL per code (e.g. `pl` → `https://pl.meowmatrix.eu/…` only).
7. `https://cms.meowmatrix.eu/` still serves CMS; `/admin` on public hosts still redirects to CMS.
8. Consent-gated GA `G-DYW7XKFF52` and `public/google0220a24d3a78e343.html` unchanged.

## CMS notes

- Portfolio: `is_demo`, `markets`, `demo_label`, `demo_disclaimer` are fillable for editors.
- Blog posts: `markets` JSON (e.g. `["pl","eu"]`) controls host visibility; `null` = all hosts.
- Services remain shared across hosts (rewritten EN); market flavour is in page chrome + country copy config (`config/meowmatrix.php` → `markets.*.copy`).

## Multilingual (en / pl / nl / sv)

```bash
php artisan migrate --force
# Prefer --repair-defects when updating already-seeded locales (fixes MiauMatrix / broken HTML / prior seed copy).
php artisan meowmatrix:apply-i18n-translations --repair-defects
php artisan cache:clear
php artisan view:clear
```

`--repair-defects` fills empty translation fields, replaces values that still contain known seed defects (for example `MiauMatrix` / `MiauwMatrix` / placeholder tokens), and replaces fields that still match the previous shipped seed baseline. Genuine CMS edits that differ from that baseline are left unchanged. English source rows are never overwritten. Do not run a full `db:seed`.

`--only-missing` only fills empty fields and never updates existing translations.

- Market default locales (no URL prefix): `pl`→Polish, `nl`→Dutch, `se`→Swedish, `ie`/`eu`→English.
- Other languages use `/{locale}/...` on the same host.
- CMS: choose language on login; switch with EN|PL|NL|SV tabs — saves never overwrite other locales.
