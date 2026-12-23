# Known Issues, Risks & Technical Debt

All findings below are documented from reading the codebase and running local verification. **No application behaviour was altered** during onboarding (other than stripping hardcoded credentials approved before the initial Git commit).

---

## Critical

### 1. Unauthenticated & Unsigned State-Changing GET Routes (`confirm` / `cancel`)
- **Files:** [`routes/web.php#L40-L41`](file:///d:/dentistree-workspace/routes/web.php#L40-L41), [`app/Http/Controllers/AppointmentController.php#L118-L171`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php#L118-L171)
- **Details:** `GET /appointments/{appointment}/confirm` and `GET /appointments/{appointment}/cancel` have no authentication, no authorization, and no Laravel signed-URL (`signed` middleware) verification.
- **Impact:** Anyone on the internet can enumerate sequential integer IDs (`/appointments/1/confirm`, `/appointments/2/cancel`, etc.) to confirm or cancel any patient's appointment and trigger emails/SMS to patients. Email link-scanners / prefetchers can also accidentally trigger `GET` state mutations.

### 2. Fresh Database Migrations Crash Immediately
- **Files:** [`database/migrations/2024_03_30_000001_add_confirmation_fields_to_appointments_table.php`](file:///d:/dentistree-workspace/database/migrations/2024_03_30_000001_add_confirmation_fields_to_appointments_table.php), [`database/migrations/2026_03_26_054422_create_appointments_table.php`](file:///d:/dentistree-workspace/database/migrations/2026_03_26_054422_create_appointments_table.php)
- **Details:** Migration `2024_03_30_000001` sorts lexicographically before `2026_03_26_054422` and attempts `ALTER TABLE appointments` before `appointments` is created.
- **Observed Result:** `php artisan migrate --force` fails with `SQLSTATE[HY000]: General error: 1 no such table: appointments`.

### 3. SMS Password Logged in Plaintext + Credential Rotation Needed
- **Files:** [`app/Services/SMSService.php#L138-L139`](file:///d:/dentistree-workspace/app/Services/SMSService.php#L138-L139), [`config/notification.php`](file:///d:/dentistree-workspace/config/notification.php), [`app/Console/Commands/Test*.php`](file:///d:/dentistree-workspace/app/Console/Commands)
- **Details:** `SMSService::sendSMS()` logs `$this->password` and the full `$params` array (containing `user` and `password`) in plaintext via `Log::info()`. Additionally, the original archive contained hardcoded Gmail app password, `wpbot.in` keys, and DesignHost SMS credentials in `config/notification.php` and 6 `Test*.php` commands (stripped to `env()` before the `main` commit), and `storage/logs/laravel.log` in the archive may contain historical logged credentials.
- **Impact:** Anyone with log access gets SMS credentials; any previously exposed Gmail/WhatsApp/SMS credentials from the original zip should be rotated.

---

## High

### 4. Controller Writes Dropped / Non-Existent Columns (`confirmed_at`, `cancelled_at`)
- **Files:** [`database/migrations/2026_04_05_105100_clean_appointments_table.php#L22-L29`](file:///d:/dentistree-workspace/database/migrations/2026_04_05_105100_clean_appointments_table.php#L22-L29), [`app/Http/Controllers/AppointmentController.php#L121-L155`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php#L121-L155)
- **Details:** Migration `2026_04_05_105100` drops `confirmed_at` and `doctor_notes`, and `cancelled_at` was never created in any migration. Yet `confirm()` updates `'confirmed_at' => now()` and `cancel()` updates `'cancelled_at' => now()`.
- **Impact:** Even on an existing database where `appointments` was migrated, confirming or cancelling an appointment fails with a missing-column SQL error.

### 5. JavaScript Syntax Error Breaks `/appointment` Form Enhancement
- **File:** [`resources/views/appointment.blade.php#L365-L519`](file:///d:/dentistree-workspace/resources/views/appointment.blade.php#L365-L519)
- **Details:** Line 365 opens `document.getElementById('appointmentForm').addEventListener('submit', function(e) {`, while lines 455–519 comment out a legacy fetch block including its closing `// });` on line 519. Lines 521–574 (helper functions and blur listeners) sit inside the unclosed `addEventListener` callback with no closing `});`.
- **Impact:** Browser throws `SyntaxError: Unexpected end of input`, disabling AJAX submission and real-time field validation on `/appointment`.

### 6. Home Page Appointment Form Removed While JS & Anchors Still Reference It
- **File:** [`resources/views/home.blade.php#L256-L623`](file:///d:/dentistree-workspace/resources/views/home.blade.php#L256-L623)
- **Details:**
  - `#appointment` section (`L327–L336`) is an empty `<div class="appt-wrap"></div>` with extra stray closing `</div>` tags.
  - Line 256 comments out `<!-- </div>` leaving unclosed HTML inside `.whyus-bg`.
  - Carousel script (`L338–L353`) indexes `.slide` and `.dot` elements that do not exist (`TypeError`).
  - Form script (`L356–L623`) calls `document.getElementById('homeAppointmentForm').addEventListener(...)` on `null` (`TypeError`).
- **Impact:** Clicking "Book Appointment" (`#appointment`) on `/` scrolls to an empty section and throws uncaught JS errors on page load.

### 7. Hardcoded `http://localhost:8000` in Doctor Action Email Links
- **File:** [`app/Services/EmailService.php#L140-L147`](file:///d:/dentistree-workspace/app/Services/EmailService.php#L140-L147)
- **Details:** `generateActionUrl()` ignores `config('app.url')` / `config('notification.app_url')` and replaces the domain with `$appUrl = 'http://localhost:8000';`.
- **Impact:** Confirm and Cancel buttons in doctor notification emails sent from production point to `localhost:8000`.

### 8. Missing Controller Method on `POST /test-notification`
- **Files:** [`routes/web.php#L26`](file:///d:/dentistree-workspace/routes/web.php#L26), [`app/Http/Controllers/AppointmentController.php`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php)
- **Details:** Route points to `AppointmentController@testNotification`, which does not exist (`500 BadMethodCallException`).

### 9. No Rate Limiting on Public Notification-Triggering POST Endpoints
- **Files:** [`routes/web.php#L25-L33`](file:///d:/dentistree-workspace/routes/web.php#L25-L33)
- **Details:** Neither `POST /appointments/store` nor `POST /contact` has `throttle` middleware or CAPTCHA protection.
- **Impact:** Automated spam can flood the database and trigger up to 6 external notifications (Email, WhatsApp, SMS) per request, incurring SMS/API costs.

### 10. No Authentication / Admin Dashboard
- **Files:** [`app/Models/User.php`](file:///d:/dentistree-workspace/app/Models/User.php), [`routes/web.php`](file:///d:/dentistree-workspace/routes/web.php)
- **Details:** Despite `users` table and `User` model scaffolding, there is no login flow, role/permission layer, or admin UI to view, search, reschedule, or manage appointments.

---

## Medium

### 11. `ContactController` Nullable Email Breaks Patient Email Notifications & Blocks Request
- **Files:** [`app/Http/Controllers/ContactController.php#L31-L63`](file:///d:/dentistree-workspace/app/Http/Controllers/ContactController.php#L31-L63), [`app/Services/EmailService.php#L123`](file:///d:/dentistree-workspace/app/Services/EmailService.php#L123)
- **Details:** `ContactController` allows `email` to be `nullable` and calls `DoctorNotificationService::sendAppointmentNotification()` synchronously (blocking the HTTP response on external WhatsApp/SMS/SMTP calls, unlike `AppointmentController`'s `afterResponse()`). If `email` is `null`, `Mail::send(...)->to($appointment->email)` fails and logs an error.

### 12. Broken `EmailService::isEmailConfigured()` Config Keys & Direct `env()` Usage
- **Files:** [`app/Services/EmailService.php#L152-L157`](file:///d:/dentistree-workspace/app/Services/EmailService.php#L152-L157), [`app/Services/EmailTestService.php#L94-L99`](file:///d:/dentistree-workspace/app/Services/EmailTestService.php#L94-L99), [`app/Services/SMSService.php#L20-L25`](file:///d:/dentistree-workspace/app/Services/SMSService.php#L20-L25), [`app/Services/DoctorNotificationService.php#L38-L40`](file:///d:/dentistree-workspace/app/Services/DoctorNotificationService.php#L38-L40)
- **Details:**
  - `EmailService` & `EmailTestService` check `config('mail.mailer')`, `config('mail.username')`, `config('mail.password')` — keys that do not exist in Laravel 12's [`config/mail.php`](file:///d:/dentistree-workspace/config/mail.php) (`mail.default`, `mail.mailers.smtp.username`, `mail.mailers.smtp.password`).
  - `SMSService` and `DoctorNotificationService` call `env()` directly instead of `config()`, which returns `null` when `php artisan config:cache` is enabled.
  - `config/notification.php` aliases `MAIL_USERNAME` to `doctor.email` and `MAIL_PASSWORD` to `doctor.email_password`, coupling SMTP sender credentials to the recipient inbox.

### 13. Duplicate `confirmed_at` Migration Without Column Guard
- **File:** [`database/migrations/2026_03_31_082300_add_confirmed_at_to_appointments.php`](file:///d:/dentistree-workspace/database/migrations/2026_03_31_082300_add_confirmed_at_to_appointments.php)
- **Details:** Unconditionally adds `confirmed_at`, which collides with `2024_03_30_000001_add_confirmation_fields_to_appointments_table.php` if timestamps were fixed.

### 14. Stale `$fillable` / `$casts` in `Appointment` Model
- **File:** [`app/Models/Appointment.php#L24-L45`](file:///d:/dentistree-workspace/app/Models/Appointment.php#L24-L45)
- **Details:** Lists 6 dropped columns (`medical_history`, `previous_dental_work`, `referral_source`, `previous_visit`, `confirmed_at`, `doctor_notes`).

### 15. Duplicated Logic & Dead Branch in `formatPhoneNumber()`
- **Files:** [`app/Services/DoctorNotificationService.php#L47-L70`](file:///d:/dentistree-workspace/app/Services/DoctorNotificationService.php#L47-L70), [`app/Services/SMSService.php#L228-L251`](file:///d:/dentistree-workspace/app/Services/SMSService.php#L228-L251), [`app/Services/WhatsAppNotificationService.php#L116-L139`](file:///d:/dentistree-workspace/app/Services/WhatsAppNotificationService.php#L116-L139)
- **Details:** Identical phone-formatting logic is duplicated across 3 services, and the `elseif (substr($phone, 0, 1) == '+')` branch is unreachable because `preg_replace('/[^0-9]/', '', $phone)` already stripped `+`. `isEmailConfigured()` is also duplicated across `EmailService` and `EmailTestService`.

### 16. Unencrypted HTTP Used for SMS Gateway
- **Files:** [`config/sms.php#L18`](file:///d:/dentistree-workspace/config/sms.php#L18), [`app/Services/SMSService.php#L20`](file:///d:/dentistree-workspace/app/Services/SMSService.php#L20)
- **Details:** DesignHost SMS API defaults to `http://sms.designhost.in/api/mt/SendSMS`, transmitting credentials and patient phone numbers over plaintext HTTP.

### 17. Incomplete Blogs Page & Dead Newsletter Form
- **Files:** [`resources/views/blogs.blade.php`](file:///d:/dentistree-workspace/resources/views/blogs.blade.php), [`resources/views/layouts/app.blade.php#L51`](file:///d:/dentistree-workspace/resources/views/layouts/app.blade.php#L51)
- **Details:** Top navbar link to `blogs` is commented out, while the footer still links to `/blogs`. All article CTAs point to `#`, and `<form class="newsletter-form">` has no `action`, `method`, or JS handler.

### 18. Inconsistent Branding / Contact Details & Standalone Privacy Policy
- **Files:** [`resources/views/privacy-policy.blade.php`](file:///d:/dentistree-workspace/resources/views/privacy-policy.blade.php), [`resources/views/emails/patient-confirmation.blade.php#L224-L225`](file:///d:/dentistree-workspace/resources/views/emails/patient-confirmation.blade.php#L224-L225)
- **Details:** `privacy-policy.blade.php` does not extend `layouts/app.blade.php`. Email templates list `www.dentistreedental.com` and `omprakashgajre124@gmail.com` while the site domain is `dentistreeimplantstudio.com` and notifications use `dentistreeimplantcentre@gmail.com`. `patient-confirmation.blade.php` & `patient-cancellation.blade.php` list `BDS, MDS (Implantologist)` while `ourteam.blade.php` / `about.blade.php` list `BDS (GDC, Mumbai)`.

---

## Low

### 19. Unoptimized Multi-Megabyte Images in `public/images/`
- **Directory:** [`public/images/`](file:///d:/dentistree-workspace/public/images)
- **Details:** ~350 MB of raw camera/asset files (including `img11.JPG`–`img20.JPG`, `img3.JPG`, `img5.JPG`, `img6.JPG`, `Dental Implants.jpg`, `services1.jpeg` at 12–20 MB each). `gallery.blade.php` and `home.blade.php` serve these directly without resizing/compression.

### 20. Dead Code, Unused Assets & Boilerplate Tests
- **Files:** [`style.css`](file:///d:/dentistree-workspace/style.css) (unused root CSS), [`vite.config.js`](file:///d:/dentistree-workspace/vite.config.js) + [`resources/css/app.css`](file:///d:/dentistree-workspace/resources/css/app.css) + [`resources/js/app.js`](file:///d:/dentistree-workspace/resources/js/app.js) (unused Vite/Tailwind setup), `storage/images/gallery/*` (6 unreferenced WhatsApp images), `storage/images/team/*.jpg` (74–77 byte text placeholders), `storage/download` & `storage/images/download` (SVG icons), duplicate logos in `public/`, [`tests/Feature/ExampleTest.php`](file:///d:/dentistree-workspace/tests/Feature/ExampleTest.php) & [`tests/Unit/ExampleTest.php`](file:///d:/dentistree-workspace/tests/Unit/ExampleTest.php) (only default Laravel boilerplate tests; zero tests for appointments, contact, or notification services).

### 21. Inconsistent Timezone Handling
- **Files:** [`config/app.php#L68`](file:///d:/dentistree-workspace/config/app.php#L68), [`resources/views/emails/general-inquiry.blade.php#L115`](file:///d:/dentistree-workspace/resources/views/emails/general-inquiry.blade.php#L115)
- **Details:** App timezone is `UTC`. Three email templates explicitly convert to `Asia/Kolkata`, while `general-inquiry.blade.php` prints `now()` in `UTC` without timezone label.

### 22. Minimal SEO Setup
- **Files:** [`resources/views/layouts/app.blade.php`](file:///d:/dentistree-workspace/resources/views/layouts/app.blade.php), [`public/robots.txt`](file:///d:/dentistree-workspace/public/robots.txt)
- **Details:** Only `<title>` is customized per page. Missing `<meta name="description">`, canonical URLs, Open Graph tags, JSON-LD `Dentist` schema, and `sitemap.xml`.
