# AI Pro — Student Offer Landing Page (Laravel 13)

Minimal, single-page Laravel 13 landing page displaying the 3-card student offer layout (`AI Plus`, `AI Pro`, and `AI Pro + Video Premium` bundle), with locally bundled `Noto Sans Bengali` variable fonts and Alpine.js expandable feature toggles.

## Local Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

## Routes
- `GET /` — Student Offer 3-card visual
- `GET /ai-student` — Alias serving the same 3-card visual

## Deployment
- **Vercel:** Ready via `vercel.json` and `api/index.php` (static `/build/*` and `/fonts/*` served directly, `LOG_CHANNEL=stderr`, `SESSION_DRIVER=cookie`).
- **Supabase:** `.env.example` is pre-configured for Postgres pooled connection (`pgsql`, port `6543`) and S3 storage.
