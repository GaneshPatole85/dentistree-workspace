# Project Overview

## Purpose

**Dentistree Dental & Implant Studio** is a clinic website and appointment-request web application for a dental practice in Ghatkopar (W), Mumbai (Dr. Omprakash Gajre and Gayatri O. Gajre). It presents clinic information, dental treatments, gallery photos, team profiles, static blog articles, a contact form, and an appointment booking workflow with multi-channel notifications (Email, WhatsApp, and SMS).

## User Types

1. **Patients / Website Visitors (Unauthenticated):**
   - Browse clinic pages (`/`, `/about`, `/services`, `/gallery`, `/ourteam`, `/blogs`, `/privacy-policy`).
   - Submit appointment requests via `/appointment` (`POST /appointments/store`) or `/contact` (`POST /contact` with appointment-related subjects).
   - Submit general inquiries or feedback via `/contact` (`POST /contact`).
   - Receive email, WhatsApp, and SMS notifications about appointment requests, confirmations, and cancellations.
2. **Doctors / Clinic Staff (Email-Link Actors, No Login UI):**
   - Receive new appointment notifications via email, WhatsApp, and SMS.
   - Receive general inquiry emails with `Reply-To` set to the visitor's email.
   - Confirm or cancel appointments by clicking action links embedded in the doctor notification email (`GET /appointments/{appointment}/confirm` and `GET /appointments/{appointment}/cancel`).
   - There is **no** login screen, session-based role system, or web admin dashboard.

## Tech Stack & Versions

Versions verified from [`composer.json`](file:///d:/dentistree-workspace/composer.json), [`composer.lock`](file:///d:/dentistree-workspace/composer.lock), [`package.json`](file:///d:/dentistree-workspace/package.json), and [`package-lock.json`](file:///d:/dentistree-workspace/package-lock.json):

| Layer | Technology | Constraint / Locked Version |
| --- | --- | --- |
| Language / Runtime | PHP | `^8.2` (tested locally on PHP `8.2.12`) |
| Backend Framework | `laravel/framework` | `^12.0` (`v12.54.1`) |
| REPL / CLI | `laravel/tinker` | `^2.10.1` (`v2.11.1`) |
| HTTP Client | `guzzlehttp/guzzle` | `7.10.0` (via Laravel `Http` facade) |
| Mailer | `symfony/mailer` | `7.4.6` (via Laravel `Mail` facade) |
| Testing | `phpunit/phpunit` | `^11.5.50` (`11.5.55`) |
| Dev Tooling | `laravel/pint`, `laravel/pail`, `laravel/sail`, `fakerphp/faker`, `mockery/mockery`, `nunomaduro/collision` | Pint `1.29.0`, Faker `1.24.1`, Mockery `1.6.12`, Collision `v8.9.1` |
| Frontend Templating | Laravel Blade + Vanilla JS | Static CSS in `public/css/*.css` |
| Frontend Build (Scaffolded, Unused) | `vite`, `tailwindcss`, `@tailwindcss/vite`, `laravel-vite-plugin`, `axios`, `concurrently` | Vite `7.3.5`, Tailwind `4.3.0`, Laravel Vite Plugin `2.1.0`, Axios `1.17.0`, Concurrently `9.2.1` |
| External Assets (CDN) | Google Fonts (`Nunito`, `Lora`) & Font Awesome `6.5.0` (`cdnjs.cloudflare.com`) | Loaded in `resources/views/layouts/app.blade.php` |
| Database | SQLite (default in `.env.example` / `config/database.php`); MySQL/MariaDB/PgSQL/SQLSRV supported | Production DB engine is `UNVERIFIED` (no `.env` or dump in archive) |
| Package Managers | Composer (`composer.lock`), npm (`package-lock.json`) | Both `vendor/` and `node_modules/` were bundled in the source zip |

## External Services

| Service | Integration File(s) | Purpose | Notes |
| --- | --- | --- | --- |
| SMTP Mailer (configured for Gmail in defaults) | [`config/mail.php`](file:///d:/dentistree-workspace/config/mail.php), [`app/Services/EmailService.php`](file:///d:/dentistree-workspace/app/Services/EmailService.php) | Sends doctor alerts, general inquiries, and patient request/confirmation/cancellation emails | Falls back to `log` driver if `MAIL_MAILER=log` |
| WhatsApp API (`wpbot.in`) | [`config/notification.php`](file:///d:/dentistree-workspace/config/notification.php), [`app/Services/WhatsAppNotificationService.php`](file:///d:/dentistree-workspace/app/Services/WhatsAppNotificationService.php) | `POST https://wpbot.in/api/whatsapp-web/send-message` for doctor and patient WhatsApp messages | Requires `WHATSAPP_APP_KEY` and `WHATSAPP_AUTH_KEY` |
| SMS API (DesignHost) | [`config/sms.php`](file:///d:/dentistree-workspace/config/sms.php), [`app/Services/SMSService.php`](file:///d:/dentistree-workspace/app/Services/SMSService.php) | `POST http://sms.designhost.in/api/mt/SendSMS` for doctor and patient SMS alerts | Unencrypted HTTP; requires `SMS_USERNAME` and `SMS_PASSWORD` |
| Google Fonts & Font Awesome CDN | [`resources/views/layouts/app.blade.php`](file:///d:/dentistree-workspace/resources/views/layouts/app.blade.php) | Typography and UI icons | External browser dependency |

## Folder Structure

- [`app/Console/Commands/`](file:///d:/dentistree-workspace/app/Console/Commands) — 10 Artisan commands (`sms:test*`) for testing DesignHost SMS and notification flows.
- [`app/Http/Controllers/`](file:///d:/dentistree-workspace/app/Http/Controllers) — Web controllers (`AppointmentController`, `ContactController`, `HomeController`, and 5 single-method static view controllers).
- [`app/Models/`](file:///d:/dentistree-workspace/app/Models) — `Appointment` and `User` Eloquent models.
- [`app/Providers/AppServiceProvider.php`](file:///d:/dentistree-workspace/app/Providers/AppServiceProvider.php) — Singleton registrations for `EmailService` and `DoctorNotificationService`.
- [`app/Services/`](file:///d:/dentistree-workspace/app/Services) — Multi-channel notification orchestration and transport wrappers (`EmailService`, `WhatsAppNotificationService`, `SMSService`, `DoctorNotificationService`, `EmailTestService`).
- [`bootstrap/`](file:///d:/dentistree-workspace/bootstrap) — Laravel 12 application bootstrap (`app.php`, `providers.php`).
- [`config/`](file:///d:/dentistree-workspace/config) — Standard Laravel configs plus custom [`config/notification.php`](file:///d:/dentistree-workspace/config/notification.php) and [`config/sms.php`](file:///d:/dentistree-workspace/config/sms.php).
- [`database/`](file:///d:/dentistree-workspace/database) — 8 migrations (3 Laravel core + 5 `appointments`), `DatabaseSeeder`, and `UserFactory`.
- [`public/`](file:///d:/dentistree-workspace/public) — Web root (`index.php`, `.htaccess`, `robots.txt`, `css/*.css`, `images/*`, logos, `.well-known/acme-challenge/*`). No `public/build/` directory exists.
- [`resources/`](file:///d:/dentistree-workspace/resources) — Blade templates (`views/*.blade.php`, `views/layouts/app.blade.php`, `views/emails/*.blade.php`) and unused Vite assets (`css/app.css`, `js/*`).
- [`routes/`](file:///d:/dentistree-workspace/routes) — [`web.php`](file:///d:/dentistree-workspace/routes/web.php) and [`console.php`](file:///d:/dentistree-workspace/routes/console.php).
- [`storage/`](file:///d:/dentistree-workspace/storage) — Framework directories plus unused `storage/images/gallery/*`, `storage/images/team/*.jpg` placeholders, and `storage/download` SVGs.
- [`tests/`](file:///d:/dentistree-workspace/tests) — Default PHPUnit `Unit\ExampleTest` and `Feature\ExampleTest`.
- [`style.css`](file:///d:/dentistree-workspace/style.css) — Unused root-level stylesheet outside `public/`.

## Source Completeness

All backend PHP source (`app/`, `bootstrap/`, `config/`, `database/`, `routes/`) and frontend Blade/CSS/JS source (`resources/views/`, `public/css/`) are present in full. There are no compiled Vite bundles (`public/build/`), because the Blade views load static CSS files from `public/css/` and inline `<script>` tags rather than Vite.
