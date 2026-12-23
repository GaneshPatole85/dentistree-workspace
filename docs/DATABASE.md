# Database Schema & Models

## Connection Configuration

- [`config/database.php`](file:///d:/dentistree-workspace/config/database.php) defaults `DB_CONNECTION` to `sqlite` (`database/database.sqlite`), and supports `mysql`, `mariadb`, `pgsql`, and `sqlsrv`.
- Production database engine and live schema state are `UNVERIFIED` because no `.env` or SQL dump was included in the archive.

## Migrations (Ordered by Filename / Execution Order)

| # | Migration File | Purpose | Status / Issue |
| --- | --- | --- | --- |
| 1 | `0001_01_01_000000_create_users_table.php` | Creates `users`, `password_reset_tokens`, `sessions` | Runs cleanly |
| 2 | `0001_01_01_000001_create_cache_table.php` | Creates `cache`, `cache_locks` | Runs cleanly |
| 3 | `0001_01_01_000002_create_jobs_table.php` | Creates `jobs`, `job_batches`, `failed_jobs` | Runs cleanly |
| 4 | `2026_03_26_054422_create_appointments_table.php` | Creates `appointments` (`id`, `first_name`, `last_name`, `email`, `phone`, `preferred_time_slot`, `message`, `agreed_to_contact`, `status`, timestamps) | Runs cleanly |
| 5 | `2026_03_27_000001_add_confirmation_fields_to_appointments_table.php` | Alters `appointments` to add `status`, `confirmed_at`, `doctor_notes` (guarded with `hasColumn`) | Runs cleanly (renamed from `2024_03_30_000001`) |
| 6 | `2026_03_31_082300_add_confirmed_at_to_appointments.php` | Adds `confirmed_at` after `status` (guarded with `hasColumn`) | Runs cleanly |
| 7 | `2026_04_04_104219_add_missing_fields_to_appointments_table.php` | Adds `age`, `gender`, `preferred_date`, `appointment_type`, `urgency`, `medical_history`, `previous_dental_work`, `chief_complaint`, `referral_source`, `previous_visit` | Runs cleanly |
| 8 | `2026_04_05_105100_clean_appointments_table.php` | Drops `message`, renames `chief_complaint` -> `message`, drops `medical_history`, `previous_dental_work`, `referral_source`, `previous_visit`, `confirmed_at`, `doctor_notes` | Runs cleanly |
| 9 | `2026_04_06_000001_add_confirmation_and_cancellation_timestamps_to_appointments_table.php` | Adds `confirmed_at` and `cancelled_at` (`timestamp()->nullable()`) with `hasColumn` guards | Runs cleanly |
| 10 | `2026_04_06_000002_add_action_token_to_appointments_table.php` | Adds unique nullable `action_token` (64 chars) for single-use confirm/cancel actions | Runs cleanly |
| 11 | `2026_04_06_000003_add_visited_fields_to_appointments_table.php` | Adds nullable `visited_at` and unique nullable `visit_token` (64 chars) | Runs cleanly |
| 12 | `2026_12_23_000001_add_completed_status_and_undo_to_appointments_table.php` | Extends `status` to include `completed` / `no_show` and adds `completed_at` + unique `undo_token` | Runs cleanly |

## Tables

### `appointments` (Effective Schema After Migration #12)

| Column | Type | Nullable / Default | Notes |
| --- | --- | --- | --- |
| `id` | `bigint` / `integer` PK | Auto-increment | |
| `first_name` | `string` | NOT NULL | |
| `last_name` | `string` | NOT NULL | Empty string `''` when Contact form has single word name |
| `email` | `string` | `nullable` | Required in `/appointments/store`, optional in `/contact` |
| `phone` | `string` | NOT NULL | Validated as 10-digit Indian mobile (`^[6-9][0-9]{9}$`) |
| `preferred_time_slot` | `string` | `nullable` | Set to `null` from `/contact` |
| `agreed_to_contact` | `boolean` | default `false` | |
| `status` | `enum('pending','confirmed','cancelled','completed','no_show')` | default `'pending'` | `'completed'` requires `completed_at` to count |
| `action_token` | `string(64)` | `nullable`, unique | Single-use token cleared on confirm/cancel |
| `visit_token` | `string(64)` | `nullable`, unique | Single-use completion token generated on confirm, cleared on completion |
| `undo_token` | `string(64)` | `nullable`, unique | Single-use undo token generated on completion, cleared on undo |
| `confirmed_at` | `timestamp` | `nullable` | Set by `AppointmentController@confirm` |
| `cancelled_at` | `timestamp` | `nullable` | Set by `AppointmentController@cancel` |
| `visited_at` | `timestamp` | `nullable` | Legacy visit timestamp (also set/cleared on complete/undo) |
| `completed_at` | `timestamp` | `nullable` | Set by `AppointmentController@markCompleted`, cleared by `undoCompleted` |
| `age` | `integer` | `nullable` | Set to `null` from `/contact` |
| `gender` | `enum('male','female','other')` | `nullable` | Set to `null` from `/contact` |
| `preferred_date` | `date` | `nullable` | Set to `null` from `/contact` |
| `appointment_type` | `string` | `nullable` | Set to `'consultation'` from `/contact` |
| `urgency` | `enum('routine','urgent','emergency')` | `nullable` | Set to `'routine'` from `/contact` |
| `message` | `text` | `nullable` | Renamed from `chief_complaint` in migration #8 |
| `created_at`, `updated_at` | `timestamp` | `nullable` | Managed by Eloquent |

### Framework Tables (`0001_01_01_*`)

- **`users`**: `id`, `name`, `email` (unique), `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`.
- **`password_reset_tokens`**: `email` (PK), `token`, `created_at`.
- **`sessions`**: `id` (PK), `user_id` (`foreignId`, nullable, indexed — no FK constraint), `ip_address`, `user_agent`, `payload`, `last_activity` (indexed).
- **`cache`**, **`cache_locks`**: Laravel database cache driver tables.
- **`jobs`**, **`job_batches`**, **`failed_jobs`**: Laravel database queue driver tables (unused by `afterResponse()`).

## Relationships

There are **no foreign key constraints** or Eloquent model relationships (`hasMany`, `belongsTo`) defined in [`Appointment.php`](file:///d:/dentistree-workspace/app/Models/Appointment.php) or [`User.php`](file:///d:/dentistree-workspace/app/Models/User.php). `sessions.user_id` is an unconstrained nullable `unsignedBigInteger` index.

## Models & Seeders

- [`App\Models\Appointment`](file:///d:/dentistree-workspace/app/Models/Appointment.php):
  - `$fillable` and `$casts` are aligned with all columns in `appointments` (including `preferred_date`, `agreed_to_contact`, `confirmed_at`, `cancelled_at`).
  - Accessors/helpers: `getFullNameAttribute()`, `isPending()`, `isConfirmed()`, `isCancelled()`, `getStatusBadgeAttribute()`.
- [`App\Models\User`](file:///d:/dentistree-workspace/app/Models/User.php): Standard Laravel `Authenticatable` model; unused in routes/controllers.
- [`DatabaseSeeder`](file:///d:/dentistree-workspace/database/seeders/DatabaseSeeder.php): Seeds one test user (`test@example.com`) via `UserFactory` (password `'password'`).
