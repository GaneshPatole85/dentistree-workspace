<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * Send appointment request email to doctor
     */
    public function sendAppointmentRequestToDoctor(Appointment $appointment)
    {
        try {
            $confirmUrl = $this->generateActionUrl('appointments.confirm', $appointment->id);
            $cancelUrl = $this->generateActionUrl('appointments.cancel', $appointment->id);
            
            $doctorEmail = config('notification.doctor.email', 'dentistreeimplantcentre@gmail.com');
            
            Mail::send('emails.doctor-appointment-request', [
                'appointment' => $appointment,
                'confirmUrl' => $confirmUrl,
                'cancelUrl' => $cancelUrl
            ], function ($message) use ($appointment, $doctorEmail) {
                $message->to($doctorEmail)
                    ->subject(" New Appointment Request - {$appointment->first_name} {$appointment->last_name}")
                    ->from(config('notification.doctor.email'), 'Dentistree Dental Studio');
            });
            
            Log::info("Doctor appointment request email sent successfully to: {$doctorEmail}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Failed to send doctor appointment request email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send confirmation email to patient
     */
    public function sendConfirmationToPatient(Appointment $appointment)
    {
        try {
            Mail::send('emails.patient-confirmation', [
                'appointment' => $appointment
            ], function ($message) use ($appointment) {
                $message->to($appointment->email)
                    ->subject(" Appointment Confirmed - Dentistree Dental Studio")
                    ->from(config('notification.doctor.email'), 'Dentistree Dental Studio');
            });
            
            Log::info("Patient confirmation email sent successfully to: {$appointment->email}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Failed to send patient confirmation email: " . $e->getMessage());
            return false;
        }
    }
    
        
    /**
     * Send general inquiry email to doctor
     */
    public function sendGeneralInquiry($data)
    {
        try {
            $doctorEmail = config('notification.doctor.email', 'dentistreeimplantcentre@gmail.com');
            
            Mail::send('emails.general-inquiry', [
                'data' => $data
            ], function ($message) use ($data, $doctorEmail) {
                $message->to($doctorEmail)
                    ->subject("General Inquiry - {$data['subject']} from {$data['name']}")
                    ->from(config('notification.doctor.email'), 'Dentistree Dental Studio')
                    ->replyTo($data['email'], $data['name']);
            });
            
            Log::info("General inquiry email sent successfully to: {$doctorEmail}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Failed to send general inquiry email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send cancellation email to patient
     */
    public function sendCancellationToPatient(Appointment $appointment)
    {
        try {
            Mail::send('emails.patient-cancellation', [
                'appointment' => $appointment
            ], function ($message) use ($appointment) {
                $message->to($appointment->email)
                    ->subject(" Appointment Cancelled - Dentistree Dental Studio")
                    ->from(config('notification.doctor.email'), 'Dentistree Dental Studio');
            });
            
            Log::info("Patient cancellation email sent successfully to: {$appointment->email}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Failed to send patient cancellation email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send appointment request received email to patient
     */
    public function sendRequestReceivedToPatient(Appointment $appointment)
    {
        try {
            Mail::send('emails.patient-request-received', [
                'appointment' => $appointment
            ], function ($message) use ($appointment) {
                $message->to($appointment->email)
                    ->subject(" Appointment Request Received - Dentistree Dental Studio")
                    ->from(config('notification.doctor.email'), 'Dentistree Dental Studio');
            });
            
            Log::info("Patient request received email sent successfully to: {$appointment->email}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Failed to send patient request received email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate action URL with proper domain
     */
    private function generateActionUrl($routeName, $appointmentId)
    {
        $url = route($routeName, $appointmentId);
        $appUrl = 'http://localhost:8000'; // Hardcoded for development
        
        // Replace localhost/domain with configured URL
        return preg_replace('/https?:\/\/[^\/]+/', $appUrl, $url);
    }
    
    /**
     * Check if email is properly configured
     */
    public function isEmailConfigured()
    {
        return config('mail.mailer') !== 'log' && 
               config('mail.username') && 
               config('mail.password');
    }
    
    /**
     * Send email with fallback to log
     */
    public function sendWithFallback($template, $data, $callback, $fallbackMessage = null)
    {
        if (!$this->isEmailConfigured()) {
            $this->logFallbackEmail($template, $data, $fallbackMessage);
            return false;
        }
        
        try {
            Mail::send($template, $data, $callback);
            return true;
        } catch (\Exception $e) {
            Log::error("Email sending failed: " . $e->getMessage());
            $this->logFallbackEmail($template, $data, $fallbackMessage);
            return false;
        }
    }
    
    /**
     * Log email content when email sending fails
     */
    private function logFallbackEmail($template, $data, $message = null)
    {
        Log::info("=== EMAIL FALLBACK ===");
        Log::info("Template: {$template}");
        Log::info("Reason: Email not properly configured - using log fallback");
        
        if ($message) {
            Log::info("Custom Message: {$message}");
        }
        
        if (isset($data['appointment'])) {
            $appointment = $data['appointment'];
            Log::info("Appointment ID: {$appointment->id}");
            Log::info("Patient: {$appointment->first_name} {$appointment->last_name}");
            Log::info("Email: {$appointment->email}");
        }
    }
}
