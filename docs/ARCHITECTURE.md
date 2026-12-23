# System Architecture

## High-Level Component Diagram

```mermaid
flowchart LR
    Browser["Patient / Visitor Browser"] -->|HTTP/HTTPS| Public["public/index.php & .htaccess"]
    DoctorEmailClient["Doctor Email Client"] -->|GET confirm/cancel link| Public
    Public --> Router["routes/web.php (web middleware + CSRF)"]
    Router --> StaticCtrl["Home / About / Services / Team / Blog / Privacy Controllers"]
    Router --> ApptCtrl["AppointmentController"]
    Router --> ContactCtrl["ContactController"]

    StaticCtrl --> Views["Blade Views + public/css/*.css"]
    ApptCtrl --> Views
    ContactCtrl --> Views

    ApptCtrl --> ApptModel["App\\Models\\Appointment"]
    ContactCtrl --> ApptModel
    ApptModel --> DB[("Database (SQLite / MySQL)")]

    ApptCtrl -->|"dispatch(...)->afterResponse()"| NotifySvc["DoctorNotificationService"]
    ContactCtrl -->|synchronous| NotifySvc
    ContactCtrl -->|synchronous general inquiry| EmailSvc["EmailService"]
    ApptCtrl -->|"confirm() / cancel()"| EmailSvc
    ApptCtrl -->|"confirm()"| SMSSvc["SMSService"]

    NotifySvc --> EmailSvc
    NotifySvc --> WhatsAppSvc["WhatsAppNotificationService"]
    NotifySvc --> SMSSvc

    EmailSvc -->|Laravel Mail| SMTP["SMTP Server / Log Mailer"]
    WhatsAppSvc -->|HTTPS POST form| WPBot["wpbot.in WhatsApp API"]
    SMSSvc -->|HTTP POST form| DesignHost["sms.designhost.in SMS API"]
```

## Layer Breakdown

### 1. Entry Point & Routing
- Web requests enter [`public/index.php`](file:///d:/dentistree-workspace/public/index.php) (with Apache rewrite rules in [`public/.htaccess`](file:///d:/dentistree-workspace/public/.htaccess)), boot [`bootstrap/app.php`](file:///d:/dentistree-workspace/bootstrap/app.php), and route via [`routes/web.php`](file:///d:/dentistree-workspace/routes/web.php).
- Laravel 12's `web` middleware group applies session state, cookie encryption, and CSRF verification (`VerifyCsrfToken`) to all routes in `routes/web.php`.
- Health check `/up` is registered in [`bootstrap/app.php`](file:///d:/dentistree-workspace/bootstrap/app.php#L11), and Laravel 12's `local` disk `'serve' => true` in [`config/filesystems.php`](file:///d:/dentistree-workspace/config/filesystems.php#L36) automatically exposes `GET|HEAD /storage/{path}` and `PUT /storage/{path}` (signed URLs via Laravel's storage route).

### 2. Frontend Layer
- Server-rendered Blade templates under [`resources/views/`](file:///d:/dentistree-workspace/resources/views).
- Shared shell [`resources/views/layouts/app.blade.php`](file:///d:/dentistree-workspace/resources/views/layouts/app.blade.php) loads `/css/home.css`, Google Fonts (`Nunito`, `Lora`), Font Awesome `6.5.0`, navbar, shared contact info block (hidden on `home`), and footer.
- Page-specific CSS files in [`public/css/`](file:///d:/dentistree-workspace/public/css) (`about.css`, `appointment.css`, `contact.css`, `gallery.css`, `home.css`, `ourteam.css`, `services.css`) are included inline in individual views.
- [`resources/views/privacy-policy.blade.php`](file:///d:/dentistree-workspace/resources/views/privacy-policy.blade.php) is standalone HTML and does not extend `layouts/app.blade.php`.
- Client-side form handling uses inline vanilla `fetch()` scripts in [`appointment.blade.php`](file:///d:/dentistree-workspace/resources/views/appointment.blade.php) (currently broken by a syntax error) and [`contact.blade.php`](file:///d:/dentistree-workspace/resources/views/contact.blade.php) (posts form data and parses the returned HTML with `DOMParser`).

### 3. Dependency Injection & Services
- [`app/Providers/AppServiceProvider.php`](file:///d:/dentistree-workspace/app/Providers/AppServiceProvider.php) registers `EmailService` and `DoctorNotificationService` as container singletons.
- However, [`DoctorNotificationService::__construct()`](file:///d:/dentistree-workspace/app/Services/DoctorNotificationService.php#L20-L31) manually instantiates `new WhatsAppNotificationService()` and `new SMSService()`, and [`AppointmentController::confirm()`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php#L126-L131) / [`cancel()`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php#L157) manually instantiate `new EmailService()` and `new SMSService()` rather than using dependency injection.
- [`AppointmentController::store()`](file:///d:/dentistree-workspace/app/Http/Controllers/AppointmentController.php#L98-L100) defers notifications until after the HTTP response is sent using `dispatch(function() ...)->afterResponse()`, whereas [`ContactController::store()`](file:///d:/dentistree-workspace/app/Http/Controllers/ContactController.php#L62) runs notifications synchronously inside the request lifecycle.

### 4. Configuration & Third-Party Connectivity
- **Email:** [`EmailService`](file:///d:/dentistree-workspace/app/Services/EmailService.php) uses Laravel's `Mail::send()` with Blade templates in [`resources/views/emails/`](file:///d:/dentistree-workspace/resources/views/emails). Note: `from()` and `to()` for doctor emails read `config('notification.doctor.email')` (which reads `MAIL_USERNAME`).
- **WhatsApp:** [`WhatsAppNotificationService`](file:///d:/dentistree-workspace/app/Services/WhatsAppNotificationService.php) posts form-encoded requests (`app_key`, `auth_key`, `to`, `message`) to `https://wpbot.in/api/whatsapp-web/send-message` using Laravel's `Http::asForm()->post()`.
- **SMS:** [`SMSService`](file:///d:/dentistree-workspace/app/Services/SMSService.php) posts form-encoded requests (`user`, `password`, `senderid`, `channel=Promo`, `DCS=0`, `flashsms=0`, `number`, `text`, `route`) to `http://sms.designhost.in/api/mt/SendSMS` and checks JSON `ErrorCode == '0'`.
- **Database:** [`config/database.php`](file:///d:/dentistree-workspace/config/database.php) defaults to `sqlite` when `DB_CONNECTION` is unset. Production database connection details are `UNVERIFIED`.

### 5. SEO, Assets & Deployment Artifacts
- [`public/robots.txt`](file:///d:/dentistree-workspace/public/robots.txt) allows all crawlers (`User-agent: *` / `Disallow:`).
- No `sitemap.xml`, `<meta name="description">`, Open Graph tags, or structured JSON-LD schema are present.
- [`public/.well-known/acme-challenge/tnpQ0NgsY_8Alaj_OMy7OanA4q_EEnkjTaezJywuJj8`](file:///d:/dentistree-workspace/public/.well-known/acme-challenge/tnpQ0NgsY_8Alaj_OMy7OanA4q_EEnkjTaezJywuJj8) indicates Certbot/Let's Encrypt HTTP-01 TLS verification was used on the hosting server.
- No scheduled cron jobs (`routes/console.php` only has `inspire`) or active queue workers are used by application code (`afterResponse()` executes in-process after response flush, not via the `jobs` queue table).
