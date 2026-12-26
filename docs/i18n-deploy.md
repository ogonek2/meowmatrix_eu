# i18n deployment notes

## CMS editor workflow

The custom admin at `cms.meowmatrix.eu` (or `/admin` locally) edits content per locale without touching the public locale routing stack.

### Locales

| Code | Label      | Storage |
|------|------------|---------|
| `en` | English    | Base model columns |
| `pl` | Polski     | `translations.fields` JSON |
| `nl` | Nederlands | `translations.fields` JSON |
| `sv` | Svenska    | `translations.fields` JSON |

### Signing in

1. Open the CMS login page.
2. Choose **Content language** (EN / PL / NL / SV) before email and password.
3. Use the same credentials for every language; the picker only sets which translation you edit.

The choice is stored in session (`cms_locale`) after a successful login.

### Switching language while logged in

Use the **EN | PL | NL | SV** tabs in the admin header. This calls `GET /admin/cms-locale/{locale}` and returns you to the previous page. You stay signed in.

### Saving content

- **English:** saves to the main table columns (unchanged behavior).
- **PL / NL / SV:** saves only the `translations` row for that locale. English and other locales are not modified.
- **New records:** create in English first, then switch language to add translations.

Forms show an amber notice when editing a non-English locale. List views show titles for the active CMS locale (fallback to English).

### Database

Run migrations so `translations` exists:

```bash
cd laravel && php artisan migrate
```

### Verification (manual)

1. Log in with Polish selected; confirm header shows **Editing: Polski**.
2. Edit an existing service title; confirm English on the public site (when wired) and Polish in the CMS list with PL tab active.
3. Switch to EN tab and edit the same service; confirm the base `services.title` updates.