# Clean-Room Reverse Engineering Report — AI Pro (Student Plans)

**Target URL:** `https://one.google.com/ai-student?g1_landing_page=75&utm_source=google_search&utm_medium=web&utm_campaign=my_google_ai_upgrade_advice_card`
**Public Companion Sources Observed:**
- `https://gemini.google/students/` (`200 OK`, desktop 1440×900 & mobile 390×844 screenshots captured)
- `https://one.google.com/about/google-ai-plans/` (`200 OK`, desktop 1440×900 & mobile 390×844 screenshots captured)
- `https://one.google.com/robots.txt` & `https://one.google.com/about/sitemap.xml` (`200 OK`)

**Clean-Room Brand:** **AI Pro** (all code, copy, SVG icons, generated 3D imagery, and branding are 100% original).

---

## 1. Evidence Classification

| Finding | Status | Evidence / Basis |
|---|---|---|
| Target `/ai-student` returns HTTP 302 to `accounts.google.com/ServiceLogin` with `g1_landing_page=75` and UTM params preserved in `continue` | **CONFIRMED** | Captured via `curl.exe -sSL -D` response headers (`HTTP/1.1 302 Found`) |
| `one.google.com/robots.txt` exposes `/sitemap.xml` and `/about/sitemap.xml` | **CONFIRMED** | Directly fetched |
| Public student landing uses light `#FFFFFF` background, clean centered hero H1 (`96px` desktop, weight `500`), blue accent highlight (`#1A73E8` / `#346BF1`), solid pill CTA | **CONFIRMED** | Playwright computed styles on `gemini.google/students/` |
| Hero includes dark rounded showcase card directly beneath the primary pill CTA | **CONFIRMED** | Desktop & mobile screenshots of `gemini.google/students/` |
| Page includes centered pill anchor tabs (`Visualize`, `Notebooks`, `Tools`) | **CONFIRMED** | Desktop & mobile screenshots of `gemini.google/students/` |
| Interactive Visualizations section with 16:10 dark stage & 5 numbered slide dots | **CONFIRMED** | DOM button inspection (`1..5`) & desktop screenshot |
| Personalized Study Tools section with 4-slide horizontal carousel | **CONFIRMED** | DOM button inspection (`1..4`) & desktop screenshot |
| Extended AI Features ("Get more") section with 3-slide carousel | **CONFIRMED** | DOM button inspection (`1..3`) & desktop screenshot |
| 3-column prompt-helper grid (Homework, Exam Prep, Writing) with 4 clickable ice-blue prompt pills each | **CONFIRMED** | Desktop (3-col) & mobile (1-col stacked) screenshots |
| Secondary CTA section + FAQ accordion (4+ expandable items) + legal fine print + multi-column footer | **CONFIRMED** | Sections 5–8 and footer extracted from `gemini.google/students/` |
| Plans comparison page uses dark theme (`#000000` / `#202124`), blue accent `#1967D2` / `#8AB4F8`, 3 tiers (`Plus`, `Pro`, `Ultra`), Student Offer banner, FAQ accordion, newsletter band, sticky mobile bottom CTA bar | **CONFIRMED** | Playwright computed styles, section list, and mobile screenshot of `one.google.com/about/google-ai-plans/` |
| Student verification uses an interactive modal/step flow (e.g., SheerID style): institution/email/DOB check with instant pass OR enrollment document upload fallback | **INFERRED** | Deduced from public Google One Help docs & web research referencing SheerID verification flow |
| Tracking params (`g1_landing_page`, `utm_source`, `utm_medium`, `utm_campaign`) should be captured and persisted on submission | **INFERRED** | Present on target URL query string; persisted cleanly in `student_verifications` |
| Exact authenticated DOM inside `one.google.com/ai-student` (post-login billing checkout screen, account eligibility warnings, payment gateway widgets) | **UNKNOWN** | Blocked behind `accounts.google.com` login wall |
| Exact server-side SheerID webhook payload and billing renewal cron engine | **UNKNOWN** | Proprietary external service behind authentication |

---

## 2. Extracted Design Tokens (Mapped to Tailwind v4 `@theme`)

| Token | Value | Origin |
|---|---|---|
| Font Family | `'Instrument Sans', ui-sans-serif, system-ui, sans-serif` (locally bundled `.woff2`/`.woff`, offline-safe replacement for Google Sans) | INFERRED clean-room equivalent |
| Light Surface | `#FFFFFF` / `#F8FAFD` / `#EEF4FF` (prompt pills) | CONFIRMED (`gemini.google/students/`) |
| Dark Surface | `#000000` / `#0B0D14` / `#131620` / `#202124` | CONFIRMED (`one.google.com/about/google-ai-plans/`) |
| Primary Brand Blue | `#1A73E8` / `#1967D2` / `#346BF1` | CONFIRMED |
| Dark-Mode Highlight Blue | `#8AB4F8` | CONFIRMED |
| Text Primary (Light / Dark) | `#111827` / `#F3F4F6` | CONFIRMED |
| Text Muted (Light / Dark) | `#5F6368` / `#9AA0A6` | CONFIRMED |
| Border Subtle (Light / Dark) | `#E2E8F0` / `#2D313A` | CONFIRMED |
| Pill Radius | `9999px` | CONFIRMED |
| Showcase Card Radius | `24px` (`rounded-3xl`) | CONFIRMED |
| Prompt Pill Radius | `16px` (`rounded-2xl`) | CONFIRMED |

---

## 3. Clean-Room Route Map

| Method | URI | Purpose |
|---|---|---|
| `GET` | `/` | AI Pro Student Landing Page (light theme, carousels, prompt helper, plans teaser, FAQ) |
| `GET` | `/plans` | Full AI Plans Comparison Page (dark theme, Monthly/Annual toggle, feature matrix, FAQ, newsletter) |
| `GET` | `/verify` | Student Eligibility Verification Form (instant `.edu`/`.ac.*` match or enrollment document upload) |
| `POST` | `/verify` | Process verification (FormRequest validation, Supabase S3 upload support, persisted reference code) |
| `GET` | `/verify/status/{reference}` | Verification status tracker & redemption summary |
| `POST` | `/newsletter` | Stay-up-to-date email subscription |
| `GET` | `/terms` | Clean-room Terms of Service |
| `GET` | `/privacy` | Clean-room Privacy Policy |
| `GET/POST` | `/login`, `POST /logout` | Reviewer/Admin authentication |
| `GET` | `/admin/verifications` | Authenticated admin review queue (search, status filter, pagination) |
| `PATCH` | `/admin/verifications/{verification}` | Approve / reject pending document verifications |
| `GET` | `/api/plans` | JSON plan catalog |
| `GET` | `/api/faqs` | JSON FAQ list with optional `?q=` search & `?scope=` filter |
| `POST` | `/api/verify/check-email` | Instant university email eligibility check |

---

## 4. Supabase Postgres Schema

1. `users` (`+ role`: `'student' | 'admin'`)
2. `plans` (3 seeded tiers: `plus`, `pro`, `ultra`)
3. `feature_slides` (`visualize`, `study_tools`, `more_power`)
4. `study_prompts` (`homework`, `exam_prep`, `writing`)
5. `faqs` (`student`, `plans`, `both`)
6. `student_verifications` (FK `plan_id`, `reference_code`, `verification_method`, `status`, `document_path` for Supabase S3, UTM fields)
7. `newsletter_subscribers` (`email`, `source_page`, `region`, `subscribed_at`)
