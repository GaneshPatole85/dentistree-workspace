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
        ])->assertRedirect(route('home') . '#appointment');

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
        ])->assertRedirect(route('home') . '#appointment');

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
        ])->assertRedirect(route('home') . '#appointment');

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
        Mail::shouldReceive('send')
            ->once()
            ->withArgs(function ($view, $data) use (&$sentViews, &$renderedConfirmHtml) {
                $sentViews[] = $view;
                $renderedConfirmHtml = view($view, $data)->render();
                return $view === 'emails.patient-confirmation';
            });

        $token = $appointment->action_token;
        $this->post(route('appointments.confirm.execute', ['appointment' => $appointment->id]), [
            'token' => $token,
        ])->assertRedirect(route('home') . '#appointment');

        // Confirming a second time must NOT send a duplicate email (Mail::shouldReceive->once() enforces count=1)
        $this->post(route('appointments.confirm.execute', ['appointment' => $appointment->id]), [
            'token' => $token,
        ])->assertRedirect(route('home') . '#appointment');

        $this->assertSame(['emails.patient-confirmation'], $sentViews);
        $this->assertStringContainsString('Kavita Nair', $renderedConfirmHtml);
        $this->assertStringContainsString('Dec 28, 2026', $renderedConfirmHtml);
        $this->assertStringContainsString('Morning 9:00 AM - 11:00 AM', $renderedConfirmHtml);
        $this->assertStringContainsString('9869331061', $renderedConfirmHtml);

        // Verify failure logging when mailer throws
        Log::spy();
        Mail::shouldReceive('send')->once()->andThrow(new \RuntimeException('SMTP down'));
        $emailService = new EmailService();
        $this->assertFalse($emailService->sendConfirmationToPatient($appointment));
        Log::shouldHaveReceived('error')->withArgs(fn ($msg) => str_contains($msg, 'Failed to send patient confirmation email'));
    }

    public function test_visited_patient_count_ignores_views_and_unconfirmed_bookings_and_counts_each_visit_once(): void
    {
        Mail::fake();
        Http::fake();
        config(['sms.enabled' => false, 'notification.clinic.visited_patients_base' => 5000]);

        // Page views do not change count
        $this->get('/')->assertStatus(200)->assertSee('5,000+ Happy Patients');
        $this->get('/')->assertStatus(200)->assertSee('5,000+ Happy Patients');

        // Unconfirmed (pending) appointment cannot be marked visited and does not affect count
        $pending = Appointment::create([
            'first_name' => 'Asha',
            'last_name' => 'Rao',
            'email' => 'asha@example.com',
            'phone' => '9876543217',
            'age' => 40,
            'gender' => 'female',
            'preferred_date' => '2026-12-30',
            'preferred_time_slot' => 'Morning 9:00 AM - 11:00 AM',
            'appointment_type' => 'consultation',
            'urgency' => 'routine',
            'status' => 'pending',
        ]);

        $this->get('/')->assertSee('5,000+ Happy Patients');
        $this->post(route('appointments.visit.execute', ['appointment' => $pending->id]), ['token' => 'invalid'])
            ->assertStatus(403);

        // Confirm appointment -> generates visit_token, count still 5,000
        $this->post(route('appointments.confirm.execute', ['appointment' => $pending->id]), [
            'token' => $pending->action_token,
        ])->assertRedirect(route('home') . '#appointment');

        $pending->refresh();
        $this->assertNotEmpty($pending->visit_token);
        $this->get('/')->assertSee('5,000+ Happy Patients');

        // Unsigned visit link rejected
        $this->get("/appointments/{$pending->id}/visit")->assertStatus(403);

        // Signed GET visit preview does not increment yet
        $visitGetUrl = URL::signedRoute('appointments.visit', [
            'appointment' => $pending->id,
            'token' => $pending->visit_token,
        ]);
        $this->get($visitGetUrl)->assertStatus(200)->assertSee('Yes, Mark Patient Visited');
        $this->get('/')->assertSee('5,000+ Happy Patients');

        // Mark visited once -> count increases by exactly 1
        $visitToken = $pending->visit_token;
        $this->post(route('appointments.visit.execute', ['appointment' => $pending->id]), [
            'token' => $visitToken,
        ])->assertRedirect(route('home'));

        $this->get('/')->assertSee('5,001+ Happy Patients');

        // Repeat visit attempt does NOT double-count
        $this->post(route('appointments.visit.execute', ['appointment' => $pending->id]), [
            'token' => $visitToken,
        ])->assertRedirect(route('home'));
        $this->get($visitGetUrl)->assertStatus(200)->assertSee('Appointment Already Visited');

        $this->get('/')->assertSee('5,001+ Happy Patients');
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
