# Local Setup & Verification

## Prerequisites

- **PHP:** `>= 8.2` (verified on PHP `8.2.12`) with extensions: `pdo_sqlite` (for local DB), `pdo_mysql` (if using MySQL), `mbstring`, `openssl`, `curl`, `fileinfo`, `xml`, `tokenizer`.
- **Composer** & **Node.js / npm** (optional unless reinstalling dependencies; `vendor/` and `node_modules/` are already extracted from the archive and locked by [`composer.lock`](file:///d:/dentistree-workspace/composer.lock) and [`package-lock.json`](file:///d:/dentistree-workspace/package-lock.json)).

> **Safety Rule:** Do **not** upgrade packages (`composer update` / `npm update`), and do **not** configure production SMTP, WhatsApp, SMS, or remote DB credentials in your local `.env`.

## 1. Environment Variables (`.env.example`)

[`.env.example`](file:///d:/dentistree-workspace/.env.example) contains variable names only (`VAR=`). For safe local execution without contacting external services, create an untracked `.env` with:

```dotenv
APP_NAME="Dentistree Dental & Implant Studio"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

LOG_CHANNEL=single
LOG_LEVEL=debug

DB_CONNECTION=sqlite

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local

MAIL_MAILER=log
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@localhost"
MAIL_FROM_NAME="Dentistree Local"

DOCTOR_PHONE=
DOCTOR_PHONE_2=
APPOINTMENT_CONFIRM_URL=${APP_URL}/appointments/{id}/confirm
APPOINTMENT_CANCEL_URL=${APP_URL}/appointments/{id}/cancel
APPOINTMENT_COMPLETE_URL=${APP_URL}/appointments/{id}/complete
APPOINTMENT_UNDO_URL=${APP_URL}/appointments/{id}/complete/undo
PATIENT_COUNT_BASE=0
WHATSAPP_APP_KEY=
WHATSAPP_AUTH_KEY=
SMS_USERNAME=
SMS_PASSWORD=
SMS_ENABLED=false
```

Generate the local application key:

```powershell
php artisan key:generate
```

## 2. Database Setup (Local SQLite)

Create an empty SQLite file and run migrations:

```powershell
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate:fresh --force
```

All 11 migrations execute cleanly and create `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, and `appointments`.

## 3. Running Locally

Start the built-in server:

```powershell
php -S 127.0.0.1:8000 -t public
# or: php artisan serve --host=127.0.0.1 --port=8000
```

## 4. Verification Results (Observed Locally)

Tested against local SQLite + `MAIL_MAILER=log` + disabled WhatsApp/SMS:

| Check / Endpoint | Observed Result | Notes |
| --- | --- | --- |
| `php artisan migrate:fresh --force` | `Passed` (11/11 migrations) | Creates schema including `action_token`, `visit_token`, `confirmed_at`, `cancelled_at`, `visited_at` |
| `GET /`, `/about`, `/services`, `/gallery`, `/ourteam`, `/appointment`, `/contact`, `/blogs`, `/privacy-policy`, `/up` | `200 OK` | All 10 routes render cleanly (0 browser console/network errors) |
| `POST /contact` (`subject=general`) | `302` redirect to `/contact` | Inquiry email logged via `MAIL_MAILER=log` |
| `POST /appointments/store` (no CSRF) | `419` | CSRF protection active |
| `POST /appointments/store` (empty JSON) | `422` JSON | Validation returns JSON error array |
| `POST /appointments/store` (valid JSON) | `200` JSON (`{"success":true,...}`) | Saves `appointments` row; skips SMS (`SMS_ENABLED=false`) and logs email |
| `GET /appointments/1/confirm` (unsigned) | `403 Forbidden` | Rejected by `signed` middleware |
| `php artisan test` | `15 passed (121 assertions)` | Unit + Feature suites pass with `Mail::fake()` / `Http::fake()` (run outside Windows sandbox) |
