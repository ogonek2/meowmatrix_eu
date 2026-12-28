# EU CMS seed data

English content for the independent meowmatrix.eu CMS.

Each record includes `source_key` (e.g. `crm-service-86`) for idempotent seeding:
seeders **insert only when missing** and never overwrite admin edits.

Collections: services (hierarchy via `parent_source_key`), portfolio, team, faq, testimonials.

`image_url` / `photo_url` / `avatar_url` may point at CDN URLs; run `php artisan cms:import-media` after seed to copy into local public storage.
