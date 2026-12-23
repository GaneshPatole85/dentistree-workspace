# AGENTS.md — Dentistree Dental & Implant Studio

Mandatory rules and project map for AI agents working in `d:\dentistree-workspace`. Read this file and the relevant `docs/` file(s) before making any change.

## Rules

1. **Git Workflow:**
   - `main` holds the clean baseline import (`chore: initial import of original project`).
   - Do all work on branch `ganesh-apis-website` unless explicitly told otherwise.
   - Before any future code change: explain the current flow, list files to touch and risks, wait for user approval, make the smallest safe change, test it, and update `docs/` + `AGENTS.md`.
2. **Production Safety & Secrets:**
   - Treat this as a live clinic production codebase. **Never** connect to, migrate, seed, or write to any remote database or third-party API, and **never** send real emails, SMS, or WhatsApp messages during development or testing.
   - Use local SQLite (`DB_CONNECTION=sqlite`), `MAIL_MAILER=log`, `SMS_ENABLED=false`, and empty `WHATSAPP_APP_KEY` / `WHATSAPP_AUTH_KEY` / `SMS_USERNAME` / `SMS_PASSWORD` in `.env`.
   - **Never** commit `.env`, database files (`*.sqlite`, `*.sql`), logs (`storage/logs/*`), or hardcoded credentials.
3. **Truthfulness & Scope:**
   - Base statements strictly on files read and commands run. Cite exact file paths. Mark unconfirmed production details as `UNVERIFIED`.
   - Do not upgrade Composer or npm packages without explicit approval.

## Project Map

| Path | Purpose |
| --- | --- |
| `routes/web.php` | All 13 application web routes (plus framework `/up` and `storage/*` routes) |
| `routes/console.php` | Default `inspire` Artisan command |
| `app/Http/Controllers/` | `HomeController`, `AppointmentController`, `ContactController`, and 5 static page controllers |
| `app/Models/Appointment.php` | Appointment Eloquent model (aligned with migrated `appointments` table) |
| `app/Models/User.php` | Default Laravel User model (currently unused; no auth routes exist) |
| `app/Services/` | `DoctorNotificationService`, `EmailService`, `WhatsAppNotificationService`, `SMSService`, `EmailTestService` |
| `app/Support/PhoneFormatter.php` | Shared Indian/international phone number normalizer (`91...`) |
| `app/Console/Commands/` | 10 `sms:*` diagnostic/test Artisan commands |
| `app/Providers/AppServiceProvider.php` | Registers `EmailService` and `DoctorNotificationService` as singletons |
| `config/notification.php` | Clinic doctor email (`DOCTOR_EMAIL` / `MAIL_USERNAME`), phones, and `wpbot.in` WhatsApp API configuration |
| `config/sms.php` | DesignHost SMS API configuration and message templates |
| `database/migrations/` | Framework tables + 8 `appointments` migrations (ordered; run cleanly on fresh DB) |
| `resources/views/` | Blade templates extending `layouts/app.blade.php` (except `privacy-policy.blade.php`); `appointments/action-confirm.blade.php` for scanner-safe confirm/cancel/visit |
| `resources/views/emails/` | 5 HTML email Blade templates (doctor request, patient received/confirm/cancel, general inquiry) |
| `public/css/` | Active static CSS stylesheets loaded directly by Blade views |
| `public/images/` | Clinic photos, logos, and service images (~350 MB) |
| `docs/` | Detailed onboarding docs (`OVERVIEW.md`, `ARCHITECTURE.md`, `API.md`, `DATABASE.md`, `FLOWS.md`, `SETUP.md`, `ISSUES.md`) |

## Important Notes Before Editing

- **No web admin panel or user auth:** `User` model exists from Laravel scaffolding, but there are no login or dashboard routes. Doctor confirm/cancel/visit links use signed single-use URLs (`signed` middleware + `GET` confirmation preview -> `POST` execution).
- **Vite is not wired up:** `package.json` / `vite.config.js` / `resources/css/app.css` exist from Laravel 12 scaffolding, but views do not use `@vite(...)` — they link `public/css/*.css`.
- **Large static assets:** `public/images/` holds ~350 MB of unoptimized images; avoid duplicating or rewriting them unnecessarily.
- **PHPUnit on Windows AppContainer sandbox:** PHPUnit's `is_readable('vendor/autoload.php')` check requires running outside the sandbox (`php artisan test` passes 9/9 tests).
