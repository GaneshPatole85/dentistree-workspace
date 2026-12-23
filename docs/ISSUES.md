# Known Issues, Risks & Technical Debt

This file tracks all findings discovered during onboarding and their current status on branch `ganesh-apis-website`.

---

## Resolved on `ganesh-apis-website`

- **#1 [RESOLVED] Unsigned `confirm` / `cancel` GET routes:** Added `signed` middleware in [`routes/web.php`](file:///d:/dentistree-workspace/routes/web.php) and `URL::signedRoute()` in [`EmailService.php`](file:///d:/dentistree-workspace/app/Services/EmailService.php).
- **#2 [RESOLVED] Fresh DB migrations crashing:** Reordered `2024_03_30_000001` -> `2026_03_27_000001`, added `hasColumn` guards, and added `2026_04_06_000001_add_confirmation_and_cancellation_timestamps_to_appointments_table.php`.
- **#3 [RESOLVED in code; rotate prod secrets] Plaintext SMS password logging:** Removed password logging and masked `password` in [`SMSService.php`](file:///d:/dentistree-workspace/app/Services/SMSService.php); `SMSService` now enforces `config('sms.enabled')`.
- **#4 & #13 & #14 [RESOLVED] Schema vs Controller & Model mismatch:** Added `confirmed_at` / `cancelled_at` migration and updated [`Appointment.php`](file:///d:/dentistree-workspace/app/Models/Appointment.php) `$fillable` & `$casts`.
- **#5 [RESOLVED] `/appointment` JS syntax error:** Removed dead commented blocks and closed `addEventListener('submit', ...)` in [`appointment.blade.php`](file:///d:/dentistree-workspace/resources/views/appointment.blade.php).
- **#6 [RESOLVED] `home.blade.php` unclosed HTML & dead JS:** Fixed `</div>` nesting, replaced empty `#appointment` section with a `/appointment` CTA, and removed dead `.slide`/`#homeAppointmentForm` JS.
- **#7 [RESOLVED] Hardcoded `http://localhost:8000` in email links:** Replaced with `URL::signedRoute()`.
- **#8 [RESOLVED] Dead `POST /test-notification` route:** Removed from [`routes/web.php`](file:///d:/dentistree-workspace/routes/web.php).
- **#9 [RESOLVED] Unrate-limited public POST endpoints:** Added `throttle:10,1` on `/appointments/store` and `/contact`.
- **#11 & #12 & #15 [RESOLVED] Notification service bugs:** Deferred `ContactController` notifications with `afterResponse()`, guarded null patient emails, fixed `isEmailConfigured()` Laravel 12 keys, moved `SMSService`/`DoctorNotificationService` off raw `env()` to `config()`, wired `DOCTOR_EMAIL` in `config/notification.php`, and extracted [`PhoneFormatter`](file:///d:/dentistree-workspace/app/Support/PhoneFormatter.php).
- **#17 [RESOLVED partially] Blog newsletter reload:** Added client-side submit handler in [`blogs.blade.php`](file:///d:/dentistree-workspace/resources/views/blogs.blade.php); articles remain static `#` placeholders.
- **#21 [RESOLVED] `general-inquiry.blade.php` UTC timestamp:** Updated to `Asia/Kolkata` IST.
- **T1 [RESOLVED]:** Added `"Developed by SoftGrid Info Pvt Ltd"` with official `public/images/softgrid-logo.png` on the right side in [`layouts/app.blade.php`](file:///d:/dentistree-workspace/resources/views/layouts/app.blade.php) and [`privacy-policy.blade.php`](file:///d:/dentistree-workspace/resources/views/privacy-policy.blade.php), opening `https://softgridinfo.in/` (`target="_blank" rel="noopener"`), plus CSS cache-busting on `home.css`.
- **T2 [RESOLVED]:** Patient booking acknowledgement email verified with `preferred_date`, "Not Yet Confirmed" badge, zero action links, and failure isolation tests.
- **T3 [RESOLVED]:** Doctor email Confirm/Cancel links read `.env` URLs (`APPOINTMENT_CONFIRM_URL`, `APPOINTMENT_CANCEL_URL`, falling back to `APP_URL`), protected by `signed` + single-use `action_token` + scanner-safe `GET` preview -> `POST` execution, and idempotent on repeat clicks.
- **T4 [RESOLVED]:** Doctor email Confirm/Cancel buttons enforce inline `color: #ffffff !important;` on both `<a>` and inner `<span>`.
- **T5 [RESOLVED]:** Confirmation email includes `preferred_date`, patient details, and clinic contacts, logs failures, and avoids duplicate sends on repeat clicks.
- **T6 [RESOLVED]:** Dynamic Happy Patients count via [`Appointment::happyPatientsCount()`](file:///d:/dentistree-workspace/app/Models/Appointment.php) (`PATIENT_COUNT_BASE` default `0` + unique completed visits deduplicated on normalized phone + name, cached with failure fallback, shared by View Composer across `home`/`gallery`/`ourteam` with count-up animation), backed by doctor-only signed `complete` (IST date-guarded) and `undo` flows.
- **T7 [RESOLVED]:** Footer Contact email row aligned inside its indented bulleted item across `1440px`, `768px`, and `375px`.
- **T8 [RESOLVED]:** Navbar shortened to `74px` desktop / `66px` mobile height with unified mobile drawer and `84px` anchor scroll offset.

---

## Remaining Open Issues (By Severity)

## High

### 10. No Authentication / Admin Dashboard
- **Files:** [`app/Models/User.php`](file:///d:/dentistree-workspace/app/Models/User.php), [`routes/web.php`](file:///d:/dentistree-workspace/routes/web.php)
- **Details:** Despite `users` table and `User` model scaffolding, there is no login flow, role/permission layer, or admin UI to view, search, reschedule, or manage appointments.

### Credential Rotation Reminder (From Original Archive)
- **Details:** The original zip contained hardcoded Gmail App Password, `wpbot.in` keys, DesignHost SMS credentials, and `storage/logs/laravel.log` containing historical runtime logs. Rotate those external credentials in production.

---

## Medium

### 16. Unencrypted HTTP Used for SMS Gateway
- **Files:** [`config/sms.php#L18`](file:///d:/dentistree-workspace/config/sms.php#L18), [`app/Services/SMSService.php`](file:///d:/dentistree-workspace/app/Services/SMSService.php)
- **Details:** DesignHost SMS API defaults to `http://sms.designhost.in/api/mt/SendSMS`, transmitting credentials and patient phone numbers over plaintext HTTP (unless `SMS_URL` is configured to HTTPS and supported by the provider).

### 18. Inconsistent Branding / Contact Details & Standalone Privacy Policy
- **Files:** [`resources/views/privacy-policy.blade.php`](file:///d:/dentistree-workspace/resources/views/privacy-policy.blade.php), [`resources/views/emails/patient-confirmation.blade.php#L224-L225`](file:///d:/dentistree-workspace/resources/views/emails/patient-confirmation.blade.php#L224-L225)
- **Details:** `privacy-policy.blade.php` does not extend `layouts/app.blade.php`. Email templates list `www.dentistreedental.com` and `omprakashgajre124@gmail.com` while the site domain is `dentistreeimplantstudio.com` and notifications use `dentistreeimplantcentre@gmail.com`. `patient-confirmation.blade.php` & `patient-cancellation.blade.php` list `BDS, MDS (Implantologist)` while `ourteam.blade.php` / `about.blade.php` list `BDS (GDC, Mumbai)`.

---

## Low

### 19. Unoptimized Multi-Megabyte Images in `public/images/`
- **Directory:** [`public/images/`](file:///d:/dentistree-workspace/public/images)
- **Details:** ~350 MB of raw camera/asset files (including `img11.JPG`–`img20.JPG`, `img3.JPG`, `img5.JPG`, `img6.JPG`, `Dental Implants.jpg`, `services1.jpeg` at 12–20 MB each). `gallery.blade.php` and `home.blade.php` serve these directly without resizing/compression.

### 20. Dead / Unused Assets & Placeholder Blogs
- **Files:** [`style.css`](file:///d:/dentistree-workspace/style.css), [`vite.config.js`](file:///d:/dentistree-workspace/vite.config.js), [`resources/css/app.css`](file:///d:/dentistree-workspace/resources/css/app.css), [`resources/js/app.js`](file:///d:/dentistree-workspace/resources/js/app.js), `storage/images/gallery/*`, `storage/images/team/*.jpg` (74–77 byte placeholders), `storage/download` & `storage/images/download`, duplicate logos in `public/`, [`resources/views/blogs.blade.php`](file:///d:/dentistree-workspace/resources/views/blogs.blade.php) (`#` placeholder article links).

### 22. Minimal SEO Setup
- **Files:** [`resources/views/layouts/app.blade.php`](file:///d:/dentistree-workspace/resources/views/layouts/app.blade.php), [`public/robots.txt`](file:///d:/dentistree-workspace/public/robots.txt)
- **Details:** Only `<title>` is customized per page. Missing `<meta name="description">`, canonical URLs, Open Graph tags, JSON-LD `Dentist` schema, and `sitemap.xml`.
