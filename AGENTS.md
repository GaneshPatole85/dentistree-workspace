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
| `app/Models/Appointment.php` | Appointment Eloquent model (note: `$fillable` contains dropped columns) |
| `app/Models/User.php` | Default Laravel User model (currently unused; no auth routes exist) |
| `app/Services/` | `DoctorNotificationService`, `EmailService`, `WhatsAppNotificationService`, `SMSService`, `EmailTestService` |
| `app/Console/Commands/` | 10 `sms:*` diagnostic/test Artisan commands |
| `app/Providers/AppServiceProvider.php` | Registers `EmailService` and `DoctorNotificationService` as singletons |
| `config/notification.php` | Clinic doctor email/phones and `wpbot.in` WhatsApp API configuration |
| `config/sms.php` | DesignHost SMS API configuration and message templates |
| `database/migrations/` | Framework tables + 5 `appointments` migrations (currently broken order; see `docs/DATABASE.md`) |
| `resources/views/` | Blade templates extending `layouts/app.blade.php` (except `privacy-policy.blade.php`) |
| `resources/views/emails/` | 5 HTML email Blade templates (doctor request, patient received/confirm/cancel, general inquiry) |
| `public/css/` | Active static CSS stylesheets loaded directly by Blade views |
| `public/images/` | Clinic photos, logos, and service images (~350 MB) |
| `docs/` | Detailed onboarding docs (`OVERVIEW.md`, `ARCHITECTURE.md`, `API.md`, `DATABASE.md`, `FLOWS.md`, `SETUP.md`, `ISSUES.md`) |

## Critical Gotchas Before Editing

- **Migrations fail on a fresh DB:** `2024_03_30_000001_add_confirmation_fields_to_appointments_table.php` sorts before `2026_03_26_054422_create_appointments_table.php` and crashes `php artisan migrate`.
- **Schema vs Controller mismatch:** `2026_04_05_105100_clean_appointments_table.php` drops `confirmed_at` and `doctor_notes` (and `cancelled_at` was never migrated), but `AppointmentController::confirm()` and `cancel()` still write `confirmed_at` / `cancelled_at`.
- **Broken frontend JS:** `resources/views/appointment.blade.php` has a syntax error from a commented-out `});` (`L519`), and `resources/views/home.blade.php` runs JS against removed DOM elements (`#homeAppointmentForm`, `.slide`, `.dot`).
- **Unauthenticated state-changing GET routes:** `/appointments/{appointment}/confirm` and `/appointments/{appointment}/cancel` have no auth or signed URL middleware.
- **Vite is not wired up:** `package.json` / `vite.config.js` / `resources/css/app.css` exist from Laravel 12 scaffolding, but views do not use `@vite(...)` — they link `public/css/*.css`.
- **Config key bugs:** `EmailService::isEmailConfigured()` checks `config('mail.mailer')`, `config('mail.username')`, `config('mail.password')` (wrong keys in Laravel 12 `config/mail.php`), and `SMSService` reads `env()` directly instead of `config('sms.*')`.
