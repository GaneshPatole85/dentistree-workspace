<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Services\EmailService;
use App\Services\SMSService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ClinicFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_return_200(): void
    {
        foreach ([
            '/',
            '/about',
            '/services',
            '/gallery',
            '/ourteam',
            '/appointment',
            '/contact',
            '/blogs',
            '/privacy-policy',
        ] as $path) {
            $response = $this->get($path);
            $response->assertStatus(200)
                ->assertSee('Developed by SoftGrid Info Pvt Ltd')
                ->assertSee('https://softgridinfo.in/')
                ->assertSee('softgrid-logo.png')
                ->assertSee('rel="noopener"', false);
        }

        $this->get('/up')->assertStatus(200);

        $homeHtml = $this->get('/')->getContent();
        $this->assertStringNotContainsString('homeAppointmentForm', $homeHtml);
        $this->assertStringNotContainsString("document.querySelectorAll('.slide')", $homeHtml);
    }

    public function test_appointment_store_validates_and_creates_record(): void
    {
        Mail::fake();
        Http::fake();
        config(['sms.enabled' => false]);

        $this->postJson('/appointments/store', [])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $payload = [
            'first_name' => 'Aarav',
            'last_name' => 'Sharma',
            'email' => 'aarav@example.com',
            'phone' => '9876543210',
            'age' => 32,
            'gender' => 'male',
            'preferred_date' => now()->addDay()->format('Y-m-d'),
            'preferred_time_slot' => 'Morning 9:00 AM - 11:00 AM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'message' => 'Routine dental checkup',
            'agreed_to_contact' => true,
        ];

        $this->postJson('/appointments/store', $payload)
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('appointments', [
            'first_name' => 'Aarav',
            'last_name' => 'Sharma',
            'email' => 'aarav@example.com',
            'phone' => '9876543210',
            'status' => 'pending',
        ]);
    }

    public function test_contact_store_branches_general_and_appointment_safely(): void
    {
        Mail::fake();
        Http::fake();
        config(['sms.enabled' => false]);

        $this->post('/contact', [
            'name' => 'Priya Patel',
            'phone' => '9876543210',
            'email' => 'priya@example.com',
            'subject' => 'general',
            'message' => 'Clinic timings question',
        ])->assertRedirect('/contact');

        $this->assertDatabaseCount('appointments', 0);

        $this->post('/contact', [
            'name' => 'Rahul',
            'phone' => '9876543211',
            'email' => null,
            'subject' => 'appointment',
            'message' => 'Need urgent toothache slot',
        ])->assertRedirect('/contact');

        $this->assertDatabaseHas('appointments', [
            'first_name' => 'Rahul',
            'last_name' => '',
            'phone' => '9876543211',
            'email' => null,
            'status' => 'pending',
        ]);
    }

    public function test_confirm_and_cancel_require_valid_signed_urls(): void
    {
        Mail::fake();
        Http::fake();
        config(['sms.enabled' => false]);

        $appointment = Appointment::create([
            'first_name' => 'Neha',
            'last_name' => 'Verma',
            'email' => 'neha@example.com',
            'phone' => '9876543212',
            'age' => 28,
            'gender' => 'female',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'preferred_time_slot' => 'Evening 5:00 PM - 7:00 PM',
            'appointment_type' => 'cleaning',
            'urgency' => 'routine',
            'status' => 'pending',
        ]);

        $this->assertNotEmpty($appointment->action_token);

        // Unsigned and tampered-token requests must be rejected
        $this->get("/appointments/{$appointment->id}/confirm")->assertStatus(403);
        $this->get("/appointments/{$appointment->id}/cancel")->assertStatus(403);

        $badTokenUrl = URL::signedRoute('appointments.confirm', [
            'appointment' => $appointment->id,
            'token' => 'wrong-token',
        ]);
        $this->get($badTokenUrl)->assertStatus(403);

        // Scanner-safe GET preview must NOT mutate status or send email
        $confirmGetUrl = URL::signedRoute('appointments.confirm', [
            'appointment' => $appointment->id,
            'token' => $appointment->action_token,
        ]);
        $this->get($confirmGetUrl)
            ->assertStatus(200)
            ->assertSee('Yes, Confirm Appointment');

        $appointment->refresh();
        $this->assertSame('pending', $appointment->status);
        $this->assertNull($appointment->confirmed_at);

        // First POST confirms once and clears single-use action_token
        $this->post(route('appointments.confirm.execute', ['appointment' => $appointment->id]), [
            'token' => $appointment->action_token,
        ])->assertRedirect(route('home'));

        $appointment->refresh();
        $this->assertSame('confirmed', $appointment->status);
        $this->assertNotNull($appointment->confirmed_at);
        $this->assertNull($appointment->action_token);

        // Repeat GET and repeat/conflicting POST must NOT overwrite status
        $this->get($confirmGetUrl)
            ->assertStatus(200)
            ->assertSee('Appointment Already Confirmed');

        $this->post(route('appointments.cancel.execute', ['appointment' => $appointment->id]), [
            'token' => 'any-token',
        ])->assertRedirect(route('home'));

        $appointment->refresh();
        $this->assertSame('confirmed', $appointment->status);
        $this->assertNull($appointment->cancelled_at);
    }

    public function test_doctor_email_action_links_use_configured_production_app_url(): void
    {
        config([
            'app.url' => 'https://dentistreeimplantstudio.com',
            'notification.app_url' => null,
            'notification.appointment_actions.confirm_url' => null,
            'notification.appointment_actions.cancel_url' => null,
        ]);

        $appointment = Appointment::create([
            'first_name' => 'Rohan',
            'last_name' => 'Mehta',
            'email' => 'rohan@example.com',
            'phone' => '9876543213',
            'age' => 35,
            'gender' => 'male',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'preferred_time_slot' => 'Morning 11:00 AM - 1:00 PM',
            'appointment_type' => 'implant',
            'urgency' => 'routine',
            'status' => 'pending',
        ]);

        $capturedHtml = '';
        Mail::shouldReceive('send')
            ->once()
            ->withArgs(function ($view, $data) use (&$capturedHtml) {
                $capturedHtml = view($view, $data)->render();
                return $view === 'emails.doctor-appointment-request';
            });

        $service = new EmailService();
        $this->assertTrue($service->sendAppointmentRequestToDoctor($appointment));

        $this->assertStringContainsString("https://dentistreeimplantstudio.com/appointments/{$appointment->id}/confirm", $capturedHtml);
        $this->assertStringContainsString("https://dentistreeimplantstudio.com/appointments/{$appointment->id}/cancel", $capturedHtml);
        $this->assertStringContainsString('color: #ffffff !important;"><span style="color: #ffffff !important;">✅ Confirm Appointment</span>', $capturedHtml);
        $this->assertStringContainsString('color: #ffffff !important;"><span style="color: #ffffff !important;">❌ Cancel Appointment</span>', $capturedHtml);
        $this->assertStringNotContainsString('http://localhost', $capturedHtml);
        $this->assertStringNotContainsString('127.0.0.1', $capturedHtml);
    }

    public function test_cancel_flow_updates_cancelled_at_once_with_valid_token(): void
    {
        Mail::fake();
        Http::fake();
        config(['sms.enabled' => false]);

        $appointment = Appointment::create([
            'first_name' => 'Meera',
            'last_name' => 'Joshi',
            'email' => 'meera@example.com',
            'phone' => '9876543214',
            'age' => 29,
            'gender' => 'female',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'preferred_time_slot' => 'Evening 7:00 PM - 9:00 PM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'status' => 'pending',
        ]);

        $cancelGetUrl = URL::signedRoute('appointments.cancel', [
            'appointment' => $appointment->id,
            'token' => $appointment->action_token,
        ]);

        $this->get($cancelGetUrl)
            ->assertStatus(200)
            ->assertSee('Yes, Cancel Appointment');

        $this->post(route('appointments.cancel.execute', ['appointment' => $appointment->id]), [
            'token' => $appointment->action_token,
        ])->assertRedirect(route('home'));

        $appointment->refresh();
        $this->assertSame('cancelled', $appointment->status);
        $this->assertNotNull($appointment->cancelled_at);
        $this->assertNull($appointment->action_token);
    }

    public function test_confirmation_sends_exactly_one_patient_email_with_details_and_logs_failures(): void
    {
        Http::fake();
        config(['sms.enabled' => false]);

        $appointment = Appointment::create([
            'first_name' => 'Kavita',
            'last_name' => 'Nair',
            'email' => 'kavita@example.com',
            'phone' => '9876543215',
            'age' => 31,
            'gender' => 'female',
            'preferred_date' => '2026-12-28',
            'preferred_time_slot' => 'Morning 9:00 AM - 11:00 AM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'status' => 'pending',
        ]);

        $sentViews = [];
        $renderedConfirmHtml = '';
        $renderedCompletionMailHtml = '';
        Mail::shouldReceive('send')
            ->twice()
            ->withArgs(function ($view, $data) use (&$sentViews, &$renderedConfirmHtml, &$renderedCompletionMailHtml) {
                $sentViews[] = $view;
                $html = view($view, $data)->render();
                if ($view === 'emails.patient-confirmation') {
                    $renderedConfirmHtml = $html;
                }
                if ($view === 'emails.doctor-appointment-completion') {
                    $renderedCompletionMailHtml = $html;
                }
                return in_array($view, ['emails.patient-confirmation', 'emails.doctor-appointment-completion'], true);
            });

        $token = $appointment->action_token;
        $this->post(route('appointments.confirm.execute', ['appointment' => $appointment->id]), [
            'token' => $token,
        ])->assertRedirect(route('home'));

        // Confirming a second time must NOT send duplicate emails
        $this->post(route('appointments.confirm.execute', ['appointment' => $appointment->id]), [
            'token' => $token,
        ])->assertRedirect(route('home'));

        $this->assertSame(['emails.patient-confirmation', 'emails.doctor-appointment-completion'], $sentViews);
        $this->assertStringContainsString('Kavita Nair', $renderedConfirmHtml);
        $this->assertStringContainsString('Dec 28, 2026', $renderedConfirmHtml);
        $this->assertStringContainsString('Morning 9:00 AM - 11:00 AM', $renderedConfirmHtml);
        $this->assertStringContainsString('9869331061', $renderedConfirmHtml);
        $this->assertStringNotContainsString('/complete', $renderedConfirmHtml);
        $this->assertStringNotContainsString('/undo', $renderedConfirmHtml);
        $this->assertStringContainsString('/complete', $renderedCompletionMailHtml);
        $this->assertStringContainsString('Mark Appointment Completed', $renderedCompletionMailHtml);

        // Verify failure logging when mailer throws
        Log::spy();
        Mail::shouldReceive('send')->once()->andThrow(new \RuntimeException('SMTP down'));
        $emailService = new EmailService();
        $this->assertFalse($emailService->sendConfirmationToPatient($appointment));
        Log::shouldHaveReceived('error')->withArgs(fn ($msg) => str_contains($msg, 'Failed to send patient confirmation email'));
    }

    public function test_happy_patients_count_rules_completion_dedup_undo_and_security(): void
    {
        Mail::fake();
        Http::fake();
        config(['sms.enabled' => false, 'notification.clinic.patient_count_base' => 0]);
        Appointment::clearHappyPatientsCache();

        $todayIst = \Carbon\Carbon::today('Asia/Kolkata')->format('Y-m-d');
        $futureIst = \Carbon\Carbon::tomorrow('Asia/Kolkata')->format('Y-m-d');

        // Default base 0 on home, gallery, and ourteam
        $this->get('/')->assertStatus(200)->assertSee('0+ Happy Patients');
        $this->get('/gallery')->assertStatus(200)->assertSee('data-target="0"', false);
        $this->get('/ourteam')->assertStatus(200)->assertSee('data-target="0"', false);

        // Pending, cancelled, no_show do not change the count
        $pending = Appointment::create([
            'first_name' => 'Asha',
            'last_name' => 'Rao',
            'email' => 'asha@example.com',
            'phone' => '9876543217',
            'age' => 40,
            'gender' => 'female',
            'preferred_date' => $todayIst,
            'preferred_time_slot' => 'Morning 9:00 AM - 11:00 AM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'status' => 'pending',
        ]);
        Appointment::create([
            'first_name' => 'Ritu',
            'last_name' => 'Sen',
            'phone' => '9876543299',
            'preferred_date' => $todayIst,
            'status' => 'cancelled',
        ]);
        Appointment::create([
            'first_name' => 'Nitin',
            'last_name' => 'Kulkarni',
            'phone' => '9876543298',
            'preferred_date' => $todayIst,
            'status' => 'no_show',
        ]);

        $this->assertSame(0, Appointment::happyPatientsCount());
        $this->post(route('appointments.complete.execute', ['appointment' => $pending->id]), ['token' => 'invalid'])
            ->assertStatus(403);

        // Future confirmed appointment cannot be completed before its Asia/Kolkata date
        $futureAppt = Appointment::create([
            'first_name' => 'Future',
            'last_name' => 'Patient',
            'phone' => '9876543290',
            'preferred_date' => $futureIst,
            'status' => 'pending',
        ]);
        $this->post(route('appointments.confirm.execute', ['appointment' => $futureAppt->id]), [
            'token' => $futureAppt->action_token,
        ])->assertRedirect(route('home'));
        $futureAppt->refresh();

        $futureCompleteUrl = URL::signedRoute('appointments.complete', [
            'appointment' => $futureAppt->id,
            'token' => $futureAppt->visit_token,
        ]);
        $this->get($futureCompleteUrl)->assertStatus(403)->assertSee('Too Early to Mark Completed');
        $this->post(route('appointments.complete.execute', ['appointment' => $futureAppt->id]), [
            'token' => $futureAppt->visit_token,
        ])->assertStatus(403);

        // Confirm today's appointment -> count stays 0
        $this->post(route('appointments.confirm.execute', ['appointment' => $pending->id]), [
            'token' => $pending->action_token,
        ])->assertRedirect(route('home'));
        $pending->refresh();
        $this->assertNotEmpty($pending->visit_token);
        $this->assertSame(0, Appointment::happyPatientsCount());

        // Unsigned or invalid completion links rejected
        $this->get("/appointments/{$pending->id}/complete")->assertStatus(403);
        $badSigUrl = URL::signedRoute('appointments.complete', [
            'appointment' => $pending->id,
            'token' => 'wrong-token',
        ]);
        $this->get($badSigUrl)->assertStatus(403);

        // Signed GET preview does NOT mutate DB or increment count
        $completeGetUrl = URL::signedRoute('appointments.complete', [
            'appointment' => $pending->id,
            'token' => $pending->visit_token,
        ]);
        $this->get($completeGetUrl)->assertStatus(200)->assertSee('Yes, Mark as Completed');
        $this->assertSame(0, Appointment::happyPatientsCount());

        // Complete once -> count becomes 1 across home, gallery, ourteam
        $completeToken = $pending->visit_token;
        $this->post(route('appointments.complete.execute', ['appointment' => $pending->id]), [
            'token' => $completeToken,
        ])->assertRedirect(route('home'));

        $this->assertSame(1, Appointment::happyPatientsCount());
        $this->get('/')->assertSee('1+ Happy Patients');
        $this->get('/gallery')->assertSee('data-target="1"', false);
        $this->get('/ourteam')->assertSee('data-target="1"', false);

        // Completing a second time does NOT double-count
        $this->post(route('appointments.complete.execute', ['appointment' => $pending->id]), [
            'token' => $completeToken,
        ])->assertRedirect(route('home'));
        $this->get($completeGetUrl)->assertStatus(200)->assertSee('Appointment Already Completed');
        $this->assertSame(1, Appointment::happyPatientsCount());

        // Repeat visit for same normalized phone (+91 spaced) and name (case/space variant) adds 0
        $repeatVisit = Appointment::create([
            'first_name' => '  ASHA ',
            'last_name' => ' rao ',
            'phone' => '+91 98765 43217',
            'preferred_date' => $todayIst,
            'status' => 'confirmed',
            'confirmed_at' => now(),
            'completed_at' => now(),
        ]);
        $repeatVisit->update(['status' => 'completed']);
        $this->assertSame(1, Appointment::happyPatientsCount());

        // Undo completed status removes patient from count and restores confirmed state
        $pending->refresh();
        $undoToken = $pending->undo_token;
        $this->assertNotEmpty($undoToken);

        // Tampered undo link rejected
        $this->get("/appointments/{$pending->id}/complete/undo")->assertStatus(403);

        $undoGetUrl = URL::signedRoute('appointments.complete.undo', [
            'appointment' => $pending->id,
            'token' => $undoToken,
        ]);
        $this->get($undoGetUrl)->assertStatus(200)->assertSee('Yes, Undo Completed Status');
        $this->assertSame(1, Appointment::happyPatientsCount());

        $this->post(route('appointments.complete.undo.execute', ['appointment' => $pending->id]), [
            'token' => $undoToken,
        ])->assertRedirect(route('home'));

        $pending->refresh();
        $this->assertSame('confirmed', $pending->status);
        $this->assertNull($pending->completed_at);

        // Remove repeatVisit so count drops cleanly back to 0 after undo
        $repeatVisit->delete();
        $this->assertSame(0, Appointment::happyPatientsCount());
        $this->get('/')->assertSee('0+ Happy Patients');

        // Direct DB/status='completed' row (even with completed_at null) also counts once per unique patient
        Appointment::create([
            'first_name' => 'Vikram',
            'last_name' => 'Joshi',
            'phone' => '9876543288',
            'preferred_date' => $todayIst,
            'status' => 'completed',
        ]);
        $this->assertSame(1, Appointment::happyPatientsCount());
        $this->get('/')->assertSee('1+ Happy Patients');
    }

    public function test_pages_still_load_if_happy_patients_cache_or_query_fails(): void
    {
        config(['notification.clinic.patient_count_base' => 0]);
        \Illuminate\Support\Facades\Cache::shouldReceive('remember')
            ->atLeast()->once()
            ->andThrow(new \RuntimeException('Cache offline'));

        $this->get('/')->assertStatus(200)->assertSee('0+ Happy Patients');
        $this->get('/gallery')->assertStatus(200)->assertSee('data-target="0"', false);
    }

    public function test_booking_sends_doctor_and_patient_ack_emails_and_patient_mail_failure_does_not_block_booking(): void
    {
        Http::fake();
        config(['sms.enabled' => false]);

        $sentViews = [];
        $ackHtml = '';

        Mail::shouldReceive('send')
            ->twice()
            ->withArgs(function ($view, $data) use (&$sentViews, &$ackHtml) {
                $sentViews[] = $view;
                if ($view === 'emails.patient-request-received') {
                    $ackHtml = view($view, $data)->render();
                }
                return in_array($view, ['emails.doctor-appointment-request', 'emails.patient-request-received'], true);
            });

        $payload = [
            'first_name' => 'Siddharth',
            'last_name' => 'Kulkarni',
            'email' => 'siddharth@example.com',
            'phone' => '9876543216',
            'age' => 34,
            'gender' => 'male',
            'preferred_date' => '2026-12-29',
            'preferred_time_slot' => 'Evening 5:00 PM - 7:00 PM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'message' => 'Tooth sensitivity',
        ];

        $this->postJson('/appointments/store', $payload)
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertSame(['emails.doctor-appointment-request', 'emails.patient-request-received'], $sentViews);
        $this->assertStringContainsString('Siddharth Kulkarni', $ackHtml);
        $this->assertStringContainsString('Dec 29, 2026', $ackHtml);
        $this->assertStringContainsString('Evening 5:00 PM - 7:00 PM', $ackHtml);
        $this->assertStringContainsString('Not Yet Confirmed', $ackHtml);
        $this->assertStringNotContainsString('/confirm', $ackHtml);
        $this->assertStringNotContainsString('/cancel', $ackHtml);
        $this->assertStringNotContainsString('Confirm Appointment', $ackHtml);
        $this->assertStringNotContainsString('Cancel Appointment', $ackHtml);
    }

    public function test_patient_ack_email_failure_does_not_block_booking_or_doctor_email(): void
    {
        Http::fake();
        config(['sms.enabled' => false]);
        Log::spy();

        Mail::shouldReceive('send')
            ->twice()
            ->andReturnUsing(function ($view) {
                if ($view === 'emails.patient-request-received') {
                    throw new \RuntimeException('Patient SMTP failure');
                }
                return null;
            });

        $payload = [
            'first_name' => 'Siddharth',
            'last_name' => 'Kulkarni',
            'email' => 'siddharth2@example.com',
            'phone' => '9876543216',
            'age' => 34,
            'gender' => 'male',
            'preferred_date' => '2026-12-29',
            'preferred_time_slot' => 'Evening 5:00 PM - 7:00 PM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'message' => 'Tooth sensitivity',
        ];

        $this->postJson('/appointments/store', $payload)
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('appointments', ['email' => 'siddharth2@example.com']);
        Log::shouldHaveReceived('error')->withArgs(fn ($msg) => str_contains($msg, 'Failed to send patient request received email'));
    }

    public function test_sms_service_respects_disabled_flag_and_never_logs_passwords(): void
    {
        Http::fake();
        Log::spy();

        config([
            'sms.enabled' => false,
            'sms.providers.designhost.username' => 'dummy_user',
            'sms.providers.designhost.password' => 'super_secret_pw',
            'sms.providers.designhost.sender_id' => 'MSGSMS',
        ]);

        $appointment = new Appointment([
            'first_name' => 'Test',
            'last_name' => 'Patient',
            'phone' => '9876543210',
            'preferred_date' => now()->addDay()->format('Y-m-d'),
            'preferred_time_slot' => 'Morning 9:00 AM - 11:00 AM',
        ]);

        $sms = new SMSService();
        $this->assertFalse($sms->sendAppointmentRequestToPatient($appointment));
        Http::assertNothingSent();

        Log::shouldNotHaveReceived('info', function ($message) {
            return str_contains((string) $message, 'super_secret_pw');
        });
    }

    public function test_email_service_checks_laravel_12_mail_config_keys(): void
    {
        $service = new EmailService();

        config(['mail.default' => 'log']);
        $this->assertFalse($service->isEmailConfigured());

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.username' => 'clinic@example.com',
            'mail.mailers.smtp.password' => 'secret',
        ]);
        $this->assertTrue($service->isEmailConfigured());
    }

    public function test_doctor_email_action_links_use_env_configured_confirm_and_cancel_urls(): void
    {
        config([
            'app.url' => 'http://localhost',
            'notification.appointment_actions.confirm_url' => 'https://clinic-actions.example.com/appointments/{id}/confirm',
            'notification.appointment_actions.cancel_url' => 'https://clinic-actions.example.com/appointments/{id}/cancel',
        ]);

        $appointment = Appointment::create([
            'first_name' => 'Kavita',
            'last_name' => 'Nair',
            'email' => 'kavita@example.com',
            'phone' => '9876543219',
            'age' => 33,
            'gender' => 'female',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'preferred_time_slot' => 'Morning 9:00 AM - 11:00 AM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'status' => 'pending',
        ]);

        $capturedHtml = '';
        Mail::shouldReceive('send')
            ->once()
            ->withArgs(function ($view, $data) use (&$capturedHtml) {
                $capturedHtml = view($view, $data)->render();
                return $view === 'emails.doctor-appointment-request';
            });

        $service = new EmailService();
        $this->assertTrue($service->sendAppointmentRequestToDoctor($appointment));

        $this->assertStringContainsString("https://clinic-actions.example.com/appointments/{$appointment->id}/confirm", $capturedHtml);
        $this->assertStringContainsString("https://clinic-actions.example.com/appointments/{$appointment->id}/cancel", $capturedHtml);
        $this->assertStringNotContainsString('http://localhost', $capturedHtml);
        $this->assertStringNotContainsString('127.0.0.1', $capturedHtml);
    }
}
