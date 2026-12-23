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

Create an empty SQLite file and attempt migrations:

```powershell
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate
```

**Expected failure in current untouched codebase:** `php artisan migrate` stops at `2024_03_30_000001_add_confirmation_fields_to_appointments_table` with:
`SQLSTATE[HY000]: General error: 1 no such table: appointments`.
*(See [`docs/ISSUES.md`](file:///d:/dentistree-workspace/docs/ISSUES.md) #2 and #4 before fixing.)*

## 3. Running Locally

Start the built-in server:

```powershell
php -S 127.0.0.1:8000 -t public
# or: php artisan serve --host=127.0.0.1 --port=8000
```

## 4. Verification Results (Observed Locally)

Tested against local SQLite + `MAIL_MAILER=log` + disabled WhatsApp/SMS:

| Check / Endpoint | Observed Result | Reason / Notes |
| --- | --- | --- |
| `GET /` | `200 OK` (31,437 bytes) | Renders HTML; `#appointment` form markup is missing and inline JS throws console errors |
| `GET /about` | `200 OK` (17,543 bytes) | Renders cleanly |
| `GET /services` | `200 OK` (14,744 bytes) | Renders cleanly |
| `GET /gallery` | `200 OK` (13,349 bytes) | Renders cleanly (loads multi-MB images) |
| `GET /ourteam` | `200 OK` (18,674 bytes) | Renders cleanly |
| `GET /appointment` | `200 OK` (35,965 bytes) | Renders form; inline JS has syntax error on line 519 |
| `GET /contact` | `200 OK` (22,475 bytes) | Renders cleanly |
| `GET /blogs` | `200 OK` (21,850 bytes) | Renders static placeholder posts |
| `GET /privacy-policy` | `200 OK` (5,870 bytes) | Renders standalone HTML |
| `GET /up` | `200 OK` (1,860 bytes) | Laravel health check passes |
| `POST /contact` (`subject=general`) | `302` redirect to `/contact` | Works end-to-end; inquiry email written to `storage/logs/laravel.log` |
| `POST /appointments/store` (no CSRF) | `419` | CSRF protection active |
| `POST /appointments/store` (empty JSON) | `422` JSON | Validation rules execute and return JSON error array |
| `POST /appointments/store` (valid payload) | `500` | Fails with `no such table: appointments` because migrations cannot complete |
| `POST /contact` (`subject=appointment`) | `500` | Fails with `no such table: appointments` |
| `GET /appointments/1/confirm` & `/cancel` | `500` | Fails with `no such table: appointments` |
| `POST /test-notification` | `500` | `AppointmentController::testNotification()` method does not exist |
| `php artisan test` | `2 passed (2 assertions)` | `Unit\ExampleTest` & `Feature\ExampleTest` pass (note: Windows sandbox AppContainer blocks PHP `is_readable('vendor/autoload.php')`; runs cleanly outside sandbox) |
