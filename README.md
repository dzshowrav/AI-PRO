# AI Pro — Clean-Room Student AI Plans Landing & Verification App

Clean-room Laravel 13 rebuild inspired by the layout, responsive behavior, and user flows of student AI subscription landing pages (`one.google.com/ai-student` → login wall, supplemented by observed public pages `gemini.google/students/` and `one.google.com/about/google-ai-plans/`).

All code, branding (**AI Pro**), SVG icons, copy, and 3D imagery are **100% original**.

See [docs/REVERSE_ENGINEERING_REPORT.md](docs/REVERSE_ENGINEERING_REPORT.md) for the full `CONFIRMED` / `INFERRED` / `UNKNOWN` evidence matrix, extracted design tokens, and schema notes.

## Stack
- **Backend:** Laravel 13.48+, PHP 8.3+ (built on PHP 8.5.13)
- **Frontend:** Blade + Tailwind CSS v4 + Alpine.js (bundled offline via Vite 8; zero external runtime CDNs)
- **Database:** Supabase Postgres (`pgsql` driver, pooled connection port `6543`) — SQLite compatible for local testing
- **Storage:** Supabase Storage via S3-compatible driver (`FILESYSTEM_DISK=s3`) — local disk fallback when S3 credentials are absent
- **Hosting:** GitHub (`AI-PRO`) → Vercel Serverless (`api/index.php` + `vercel.json`)

## Local Development Setup

```bash
composer install
cp .env.example .env
# For quick local testing with SQLite: set DB_CONNECTION=sqlite and FILESYSTEM_DISK=local in .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

## Key Routes
| Route | Description |
|---|---|
| `GET /` & `/ai-student` | AI Pro Student Landing Page (light theme, 3 carousels, prompt modal, plans teaser, searchable FAQ) |
| `GET /plans` | Dark-theme Plan Comparison & Feature Matrix, Student Offer, FAQ, Newsletter form |
| `GET /verify` & `POST /verify` | Student verification flow with live academic email pre-check & document upload (Supabase S3) |
| `GET /verify/status/{ref}` | Verification reference tracker |
| `POST /newsletter` | Newsletter email subscription |
| `GET /login` / `POST /logout` | Reviewer authentication |
| `GET /admin/verifications` | Reviewer console (search, status filter, pagination, approve/reject) |
| `GET /api/plans`, `/api/faqs`, `POST /api/verify/check-email` | JSON API endpoints |

## Supabase Setup & Migration
1. Create a Supabase project and copy the **Transaction pooler** URI (port `6543`).
2. Create a private Storage bucket named `aipro-verifications` and generate **S3 Access Keys** under Storage Settings.
3. Run migrations & seed against Supabase:
   ```bash
   DB_CONNECTION=pgsql DB_URL="postgresql://postgres.<REF>:<PASS>@aws-0-<REGION>.pooler.supabase.com:6543/postgres?sslmode=require" php artisan migrate --force --seed
   ```

## Vercel Auto-Deploy
1. Import GitHub repository `AI-PRO` in Vercel.
2. Add the Environment Variables from `.env.example` (generate `APP_KEY` with `php artisan key:generate --show`).
3. Ensure `LOG_CHANNEL=stderr`, `SESSION_DRIVER=cookie`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, and `FILESYSTEM_DISK=s3`.
4. Deploy — Vercel builds frontend assets via `npm ci && npm run build` and runs Laravel via `api/index.php` (`vercel-php@0.7.4`).

> **Default seeded reviewer login:** `admin@aipro.edu.local` / password from `SEED_ADMIN_PASSWORD` (change immediately in production).
