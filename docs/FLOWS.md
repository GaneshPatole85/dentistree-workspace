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

- **Note on `/` (`home.blade.php`):** `#appointment` renders a clean call-to-action card linking directly to `/appointment` and `/contact` (dead JS referencing removed `.slide`, `.dot`, and `#homeAppointmentForm` was removed).
- **Note on `/blogs` (`blogs.blade.php`):** Article links point to `#`; the newsletter `<form>` handles submit client-side with an inline confirmation note (no backend newsletter table exists).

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
    Note over Browser: Inline JS validates fields & submits via fetch() JSON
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
            Notify->>Mail: sendAppointmentRequestToDoctor (includes signed Confirm/Cancel URLs)
            Notify->>WA: sendAppointmentToDoctor (2 clinic numbers)
            Notify->>SMS: sendAppointmentToDoctor (2 clinic numbers)
        and Patient Alerts
            Notify->>Mail: sendRequestReceivedToPatient
            Notify->>WA: sendAppointmentToPatient
            Notify->>SMS: sendAppointmentRequestToPatient
        end
    end
```

All booking, confirmation, cancellation, and contact flows are verified by `tests/Feature/ClinicFlowsTest.php` and local HTTP probes.

---

## 3. Contact Form Flow (`/contact` → `POST /contact`)

```mermaid
flowchart TD
    Submit["Visitor submits /contact form"] --> Validate["ContactController@store validates name, phone, email?, subject, message"]
    Validate -->|Invalid| BackErr["302 redirect /contact with $errors"]
    Validate -->|Valid| Branch{"subject in appointment, consultation, emergency?"}
    Branch -->|Yes| CreateAppt["Split name; Appointment::create (age/gender/date/slot = null, status='pending')"]
    CreateAppt --> SyncNotify["afterResponse(): DoctorNotificationService (Email + WA + SMS to doctor & patient)"]
    SyncNotify --> RedirectAppt["302 redirect /contact (appointment success flash)"]
    Branch -->|No: general or feedback| GenEmail["EmailService::sendGeneralInquiry() -> doctor email"]
    GenEmail --> RedirectGen["302 redirect /contact (message success flash)"]
```

- When `email` is `null` on an appointment-related contact submission, `EmailService` safely skips sending the patient email without throwing an exception.

---

## 4. Doctor Confirm / Cancel, Completion & Undo Flow

```mermaid
sequenceDiagram
    actor Actor as Doctor (Signed Email Link)
    participant GetRoute as GET /appointments/{id}/confirm|cancel|complete|complete/undo (signed)
    participant PostRoute as POST /appointments/{id}/confirm|cancel|complete|complete/undo
    participant Ctrl as AppointmentController
    participant DB as appointments table
    participant Mail as EmailService
    participant SMS as SMSService

    Actor->>GetRoute: GET signed URL + single-use token
    alt Invalid signature, wrong token, or before IST date
        GetRoute-->>Actor: 403 Forbidden
    else Already processed
        GetRoute-->>Actor: 200 Already Processed view (with Undo link if completed)
    else Valid state
        GetRoute-->>Actor: 200 Confirmation button form (scanner-safe GET)
        Actor->>PostRoute: Submit POST (+ CSRF + token)
        PostRoute->>Ctrl: DB::transaction + lockForUpdate() + clear happy-patients cache
        Ctrl->>DB: Update status/timestamps + rotate single-use tokens
        Ctrl->>Mail: Confirm/Cancel -> Patient email once; Confirm -> Doctor-only Completion email
        opt Confirm only
            Ctrl->>SMS: sendConfirmationToPatient
        end
        Ctrl-->>Actor: 302 redirect (with signed Mark as Completed or Undo link)
    end
```

## Admin Panel, Cron Jobs & File Uploads

- **Admin Panel:** None exists (`User` model is unused).
- **Cron Jobs / Scheduler:** None configured (`routes/console.php` only registers `inspire`).
- **File Uploads:** None implemented by application controllers. Laravel 12 auto-registers signed `PUT /storage/{path}` via `config/filesystems.php` (`'serve' => true`), which is unused.
