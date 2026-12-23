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
            '/up',
        ] as $path) {
            $response = $this->get($path);
            $response->assertStatus(200);
        }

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

        // Unsigned requests must be rejected
        $this->get("/appointments/{$appointment->id}/confirm")->assertStatus(403);
        $this->get("/appointments/{$appointment->id}/cancel")->assertStatus(403);

        // Signed confirm succeeds and writes confirmed_at
        $confirmUrl = URL::signedRoute('appointments.confirm', ['appointment' => $appointment->id]);
        $this->get($confirmUrl)->assertRedirect(route('home') . '#appointment');

        $appointment->refresh();
        $this->assertSame('confirmed', $appointment->status);
        $this->assertNotNull($appointment->confirmed_at);

        // Signed cancel succeeds and writes cancelled_at
        $cancelUrl = URL::signedRoute('appointments.cancel', ['appointment' => $appointment->id]);
        $this->get($cancelUrl)->assertRedirect(route('home') . '#appointment');

        $appointment->refresh();
        $this->assertSame('cancelled', $appointment->status);
        $this->assertNotNull($appointment->cancelled_at);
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
}
