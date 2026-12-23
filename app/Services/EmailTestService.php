<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailTestService
{
    /**
     * Test basic email functionality
     */
    public function testBasicEmail()
    {
        try {
            $testEmail = config('mail.from.address', 'test@example.com');
            
            Mail::raw('This is a test email from Dentistree Dental Studio.', function ($message) use ($testEmail) {
                $message->to($testEmail)
                    ->subject('Email Configuration Test')
                    ->from($testEmail, 'Dentistree Dental Studio');
            });
            
            Log::info("Test email sent successfully to: {$testEmail}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Test email failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Test appointment confirmation email
     */
    public function testAppointmentConfirmation()
    {
        try {
            // Create a test appointment
            $appointment = new \App\Models\Appointment([
                'first_name' => 'Test',
                'last_name' => 'Patient',
                'email' => config('mail.from.address', 'test@example.com'),
                'phone' => '1234567890',
                'preferred_date' => now()->addDays(1),
                'preferred_time_slot' => '10:00 AM',
                'appointment_type' => 'consultation',
                'urgency' => 'routine',
                'status' => 'confirmed'
            ]);
            
            $emailService = new EmailService();
            $success = $emailService->sendConfirmationToPatient($appointment);
            
            if ($success) {
                Log::info("Test appointment confirmation email sent successfully");
            } else {
                Log::info("Test appointment confirmation email used fallback");
            }
            
            return $success;
            
        } catch (\Exception $e) {
            Log::error("Test appointment confirmation failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check email configuration status
     */
    public function checkEmailConfig()
    {
        $config = [
            'MAIL_MAILER' => config('mail.default'),
            'MAIL_HOST' => config('mail.mailers.smtp.host'),
            'MAIL_PORT' => config('mail.mailers.smtp.port'),
            'MAIL_USERNAME' => config('mail.mailers.smtp.username'),
            'MAIL_PASSWORD' => config('mail.mailers.smtp.password') ? '***SET***' : 'NOT_SET',
            'MAIL_SCHEME' => config('mail.mailers.smtp.scheme'),
            'MAIL_FROM_ADDRESS' => config('mail.from.address'),
            'MAIL_FROM_NAME' => config('mail.from.name'),
            'IS_CONFIGURED' => $this->isEmailConfigured()
        ];

        Log::info('Email Configuration Status:', $config);
        return $config;
    }

    /**
     * Check if email is properly configured
     */
    private function isEmailConfigured()
    {
        return app(EmailService::class)->isEmailConfigured();
    }
}
