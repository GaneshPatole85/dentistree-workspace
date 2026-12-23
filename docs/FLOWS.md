# End-to-End Application Flows

## 1. Public Informational Pages

```mermaid
sequenceDiagram
    actor Visitor
    participant Route as routes/web.php
    participant Ctrl as Page Controller
    participant View as Blade View + public/css

    Visitor->>Route: GET /, /about, /services, /gallery, /ourteam, /blogs, /privacy-policy
    Route->>Ctrl: index() / gallery()
    Ctrl-->>Visitor: 200 HTML (static Blade view + public/images/* + CDN fonts/icons)
```

- **Note on `/` (`home.blade.php`):** The `#appointment` section is empty (`<div class="appt-wrap"></div>`), while inline JS tries to access `.slide`, `.dot`, and `#homeAppointmentForm`, causing browser console `TypeError`s.
- **Note on `/blogs` (`blogs.blade.php`):** Article links point to `#` and the newsletter `<form>` has no backend handler.

---

## 2. Appointment Booking Flow (`/appointment` → `POST /appointments/store`)

```mermaid
sequenceDiagram
    actor Patient
    participant Browser as /appointment (appointment.blade.php)
    participant Ctrl as AppointmentController@store
    participant DB as SQLite/MySQL (appointments)
    participant Notify as DoctorNotificationService (afterResponse)
    participant Mail as EmailService (SMTP/log)
    participant WA as WhatsAppNotificationService (wpbot.in)
    participant SMS as SMSService (sms.designhost.in)

    Patient->>Browser: Fill personal + appointment fields & submit
    Note over Browser: JS submit handler has syntax error (L519); falls back to standard POST if unparsed
    Browser->>Ctrl: POST /appointments/store (+ CSRF token)
    Ctrl->>Ctrl: Validate 11 fields
    alt Validation fails
        Ctrl-->>Browser: 422 JSON (AJAX) or 302 redirect /appointment with $errors
    else Validation passes
        Ctrl->>DB: Appointment::create($validated) [status='pending']
        Ctrl-->>Browser: 200 JSON or 302 redirect /appointment (success flash)
        Note over Ctrl,Notify: Runs after HTTP response flush
        Ctrl->>Notify: dispatch()->afterResponse()
        par Doctor Alerts
            Notify->>Mail: sendAppointmentRequestToDoctor (includes Confirm/Cancel URLs)
            Notify->>WA: sendAppointmentToDoctor (2 clinic numbers)
            Notify->>SMS: sendAppointmentToDoctor (2 clinic numbers)
        and Patient Alerts
            Notify->>Mail: sendRequestReceivedToPatient
            Notify->>WA: sendAppointmentToPatient
            Notify->>SMS: sendAppointmentRequestToPatient
        end
    end
```

- **Known Breaks:**
  1. `appointment.blade.php` line 519 leaves `addEventListener('submit', ...)` unclosed, breaking AJAX + blur validation.
  2. `EmailService::generateActionUrl()` hardcodes `http://localhost:8000` for Confirm/Cancel links in doctor emails.
  3. On a fresh local DB, `appointments` table does not exist until migration ordering is fixed.

---

## 3. Contact Form Flow (`/contact` → `POST /contact`)

```mermaid
flowchart TD
    Submit["Visitor submits /contact form"] --> Validate["ContactController@store validates name, phone, email?, subject, message"]
    Validate -->|Invalid| BackErr["302 redirect /contact with $errors"]
    Validate -->|Valid| Branch{"subject in appointment, consultation, emergency?"}
    Branch -->|Yes| CreateAppt["Split name; Appointment::create (age/gender/date/slot = null, status='pending')"]
    CreateAppt --> SyncNotify["Synchronously run DoctorNotificationService (Email + WA + SMS to doctor & patient)"]
    SyncNotify --> RedirectAppt["302 redirect /contact (appointment success flash)"]
    Branch -->|No: general or feedback| GenEmail["EmailService::sendGeneralInquiry() -> doctor email"]
    GenEmail --> RedirectGen["302 redirect /contact (message success flash)"]
```

- **Known Edge Case:** `email` is `nullable` in `ContactController@store`. If a visitor submits an appointment-related contact form without an email, patient email notifications inside `DoctorNotificationService` attempt to send to `null` and catch an exception.

---

## 4. Doctor Confirm / Cancel Link Flow

```mermaid
sequenceDiagram
    actor Actor as Doctor (or any unauthenticated HTTP client)
    participant Route as GET /appointments/{id}/confirm or /cancel
    participant Ctrl as AppointmentController
    participant DB as appointments table
    participant Mail as EmailService
    participant SMS as SMSService

    Actor->>Route: GET /appointments/{id}/confirm (or /cancel)
    Route->>Ctrl: Route-model binding loads Appointment
    Ctrl->>DB: Update status + confirmed_at (or cancelled_at)
    Note over DB: FAILS on current schema: confirmed_at dropped, cancelled_at never existed
    alt DB Update succeeds
        Ctrl->>Mail: sendConfirmationToPatient (or sendCancellationToPatient)
        opt Confirm only
            Ctrl->>SMS: sendConfirmationToPatient
        end
        Ctrl-->>Actor: 302 redirect /#appointment (success flash)
    else Exception thrown
        Ctrl-->>Actor: 302 redirect /#appointment (error flash)
    end
```

## Admin Panel, Cron Jobs & File Uploads

- **Admin Panel:** None exists (`User` model is unused).
- **Cron Jobs / Scheduler:** None configured (`routes/console.php` only registers `inspire`).
- **File Uploads:** None implemented by application controllers. Laravel 12 auto-registers signed `PUT /storage/{path}` via `config/filesystems.php` (`'serve' => true`), which is unused.
