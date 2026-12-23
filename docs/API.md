# Routes & API Reference

All application routes are defined in [`routes/web.php`](file:///d:/dentistree-workspace/routes/web.php) under Laravel's `web` middleware group (sessions + CSRF verification). Framework routes `/up` and `/storage/{path}` are added by [`bootstrap/app.php`](file:///d:/dentistree-workspace/bootstrap/app.php) and [`config/filesystems.php`](file:///d:/dentistree-workspace/config/filesystems.php).

**Authentication:** None. No routes require login, role checks, or signed URLs.

## Web Pages & GET Endpoints

| Method | Path | Name | Controller / Action | Auth | Response | DB Tables Used | Notes |
| --- | --- | --- | --- | --- | --- | --- | --- |
| `GET`/`HEAD` | `/` | `home` | `HomeController@index` | Public | `200` HTML (`home.blade.php`) | None | Includes `#appointment` CTA linking to `/appointment` |
| `GET`/`HEAD` | `/about` | `about` | `AboutController@index` | Public | `200` HTML (`about.blade.php`) | None | Static clinic history, values, team |
| `GET`/`HEAD` | `/services` | `services` | `ServicesController@index` | Public | `200` HTML (`services.blade.php`) | None | Static treatment & equipment cards |
| `GET`/`HEAD` | `/gallery` | `gallery` | `HomeController@gallery` | Public | `200` HTML (`gallery.blade.php`) | None | Loads 5 large images from `public/images/` |
| `GET`/`HEAD` | `/ourteam` | `ourteam` | `TeamController@index` | Public | `200` HTML (`ourteam.blade.php`) | None | Static profiles for 2 lead practitioners |
| `GET`/`HEAD` | `/appointment` | `appointment` | `HomeController@appointment` | Public | `200` HTML (`appointment.blade.php`) | None | Appointment form with AJAX JSON submission & field validation |
| `GET`/`HEAD` | `/contact` | `contact` | `ContactController@index` | Public | `200` HTML (`contact.blade.php`) | None | Contact form + doctor cards |
| `GET`/`HEAD` | `/blogs` | `blogs` | `BlogController@index` | Public | `200` HTML (`blogs.blade.php`) | None | Static articles (`#` links); navbar link commented out |
| `GET`/`HEAD` | `/privacy-policy` | `privacy-policy` | `PrivacyPolicyController@index` | Public | `200` HTML (`privacy-policy.blade.php`) | None | Standalone HTML (no shared layout) |
| `GET`/`HEAD` | `/up` | — | Laravel health endpoint | Public | `200` HTML | None | Configured in `bootstrap/app.php` |
| `GET`/`HEAD` | `/storage/{path}` | `storage.local` | Laravel local disk route | Signed | File stream | None | Auto-registered by `'serve' => true` in `config/filesystems.php` |
| `PUT` | `/storage/{path}` | `storage.local.upload` | Laravel local disk route | Signed | Upload response | None | Auto-registered by `'serve' => true` in `config/filesystems.php` |

## Action & Form Endpoints

### 1. `POST /appointments/store` (`appointments.store`)
- **Controller:** [`AppointmentController@store`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php)
- **Auth & Middleware:** Public + CSRF (`web`) + rate limit (`throttle:10,1`)
- **Request Fields & Validation:**
  - `first_name`: `required|string|max:255`
  - `last_name`: `required|string|max:255`
  - `email`: `required|email|max:255`
  - `phone`: `required|string|regex:/^[6-9][0-9]{9}$/|max:10`
  - `age`: `required|integer|min:1|max:120`
  - `gender`: `required|in:male,female,other`
  - `preferred_date`: `required|date|after_or_equal:today`
  - `preferred_time_slot`: `required|string|max:255`
  - `appointment_type`: `required|string|in:consultation,cleaning,implant,root_canal,orthodontics,cosmetic,emergency,other`
  - `urgency`: `required|string|in:routine,urgent,emergency`
  - `message`: `nullable|string|max:2000`
  - `agreed_to_contact`, `agree_terms`: `nullable|boolean` (`agreed_to_contact` coerced via `$request->has('agreed_to_contact')`)
- **Database Tables:** Inserts row into `appointments` (`status` defaults to `'pending'`).
- **Side Effects:** Dispatches `DoctorNotificationService::sendAppointmentNotification($appointment)` in `afterResponse()` (sends Doctor Email, Doctor WhatsApp x2, Doctor SMS x2, Patient Email, Patient WhatsApp, Patient SMS).
- **Responses:**
  - AJAX/JSON (`Accept: application/json` or `X-Requested-With: XMLHttpRequest`):
    - `200`: `{"success": true, "message": "Appointment request submitted successfully! ..."}`
    - `422`: `{"success": false, "errors": ["..."]}`
  - Standard Form:
    - `302` redirect to `/appointment` with session flash `success` or validation `$errors` + old input.

### 2. `POST /contact` (`contact.store`)
- **Controller:** [`ContactController@store`](file:///d:/dentistree-workspace/app/Http/Controllers/ContactController.php#L26-L75)
- **Auth & Middleware:** Public + CSRF (`web`) + rate limit (`throttle:10,1`)
- **Request Fields & Validation:**
  - `name`: `required|string|max:255` (split into `first_name` and `last_name` on first space)
  - `phone`: `required|string|regex:/^[6-9][0-9]{9}$/|max:10`
  - `email`: `nullable|email|max:255`
  - `subject`: `required|string|in:appointment,consultation,emergency,general,feedback`
  - `message`: `required|string|max:1000`
- **Branching & Database Tables:**
  - If `subject` in `['appointment', 'consultation', 'emergency']`:
    - Inserts into `appointments` (`age`, `gender`, `preferred_date`, `preferred_time_slot` set to `null`; `appointment_type='consultation'`; `urgency='routine'`; `agreed_to_contact=true`; `status='pending'`).
    - Defers `DoctorNotificationService::sendAppointmentNotification($appointment)` via `dispatch(...)->afterResponse()`.
  - If `subject` in `['general', 'feedback']`:
    - No DB write. Calls `EmailService::sendGeneralInquiry($validated)`.
- **Response:** `302` redirect to `/contact` with session flash `success`, or `302` back with validation errors.

### 3. `GET|POST /appointments/{appointment}/confirm` (`appointments.confirm`, `appointments.confirm.execute`)
- **Controller:** [`AppointmentController@showConfirm`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php) (`GET`), [`AppointmentController@confirm`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php) (`POST`)
- **Auth & Middleware:** `GET` uses `signed` middleware + verifies single-use `action_token` (scanner-safe preview page, never mutates on `GET`). `POST` uses `throttle:20,1`, CSRF, and single-use `action_token` inside `DB::transaction`.
- **Database Tables:** Updates `appointments` (`status='confirmed'`, `confirmed_at=now()`, `action_token=null`, `visit_token=<random>`).
- **Side Effects:** Sends `EmailService::sendConfirmationToPatient()` and `SMSService::sendConfirmationToPatient()` once (idempotent on repeat clicks).
- **Response:** `200` preview/already-processed view (`GET`) or `302` redirect to `/#appointment` (`POST`).

### 4. `GET|POST /appointments/{appointment}/cancel` (`appointments.cancel`, `appointments.cancel.execute`)
- **Controller:** [`AppointmentController@showCancel`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php) (`GET`), [`AppointmentController@cancel`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php) (`POST`)
- **Auth & Middleware:** `GET` uses `signed` middleware + `action_token` (scanner-safe preview). `POST` uses `throttle:20,1`, CSRF, and single-use `action_token`.
- **Database Tables:** Updates `appointments` (`status='cancelled'`, `cancelled_at=now()`, `action_token=null`).
- **Side Effects:** Sends `EmailService::sendCancellationToPatient()` once (idempotent on repeat clicks).
- **Response:** `200` preview/already-processed view (`GET`) or `302` redirect to `/#appointment` (`POST`).

### 5. `GET|POST /appointments/{appointment}/complete` & `/complete/undo` (`appointments.complete`, `appointments.complete.undo`)
- **Controller:** [`AppointmentController@showComplete`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php) / `markCompleted` (`POST`), `showUndoComplete` (`GET`) / `undoCompleted` (`POST`)
- **Auth & Middleware:** Doctor-only signed links (`signed` middleware on `GET`, `throttle:20,1` + CSRF + single-use token on `POST`; never sent to patients). Completion is allowed only when `status === 'confirmed'` and `preferred_date <= Carbon::today('Asia/Kolkata')`.
- **Database Tables & Cache:** Sets `status='completed'`, `completed_at=now()`, `visit_token=null`, `undo_token=<random>` (or reverses via Undo back to `confirmed` with a new `visit_token`), and clears `Appointment::HAPPY_PATIENTS_CACHE_KEY` so `Appointment::happyPatientsCount()` updates immediately.
- **Response:** `200` confirmation preview (`GET`), `403` when unsigned/invalid/before IST appointment date, or `302` redirect to `/` (`POST`).

## Artisan Console Commands

Defined in [`app/Console/Commands/`](file:///d:/dentistree-workspace/app/Console/Commands) and [`routes/console.php`](file:///d:/dentistree-workspace/routes/console.php):

| Command Signature | File | Purpose |
| --- | --- | --- |
| `inspire` | `routes/console.php` | Default Laravel quote command |
| `sms:test {phone} {message?}` | `TestSMS.php` | Tests `SMSService::sendAppointmentToDoctor()` |
| `sms:test-patient {phone} {name?}` | `TestPatientSMS.php` | Tests `SMSService::sendAppointmentRequestToPatient()` |
| `sms:test-only {phone} {name?}` | `TestSMSOnly.php` | Tests doctor + patient SMS via `SMSService` |
| `sms:test-full-flow {phone} {name?}` | `TestFullFlow.php` | Runs `DoctorNotificationService::sendAppointmentNotification()` with mock appointment |
| `sms:test-simple {phone} {message?}` | `TestSimpleSMS.php` | Direct POST to DesignHost SMS API |
| `sms:test-simple-api {phone} {message?}` | `TestSimpleAPI.php` | Minimal POST to DesignHost SMS API |
| `sms:test-exact {phone} {message?}` | `TestExactSMS.php` | GET request with query params to DesignHost SMS API |
| `sms:test-endpoint {phone} {message?}` | `TestAPIEndpoint.php` | Probes 3 DesignHost SMS URL variants |
| `sms:test-params {phone} {message?}` | `TestDifferentParams.php` | Probes 3 parameter-name combinations |
| `sms:test-password {phone} {message?}` | `TestPasswordEncoding.php` | Probes raw vs URL-encoded password params |
