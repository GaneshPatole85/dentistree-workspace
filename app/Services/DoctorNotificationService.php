<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Log;
use App\Services\EmailService;
use App\Services\WhatsAppNotificationService;
use App\Services\SMSService;

class DoctorNotificationService
{
    private $doctorEmail;
    private $doctorPhone;
    private $doctorPhone2;
    private $emailService;
    private $whatsappService;
    private $smsService;

    public function __construct(EmailService $emailService)
    {
        // Use new notification config with direct fallbacks
        $this->doctorEmail = config('notification.doctor.email', 'dentistreeimplantcentre@gmail.com');
        $this->doctorPhone = $this->formatPhoneNumber(config('notification.doctor.phone', '+91 9869331061'));
        $this->doctorPhone2 = $this->formatPhoneNumber(config('notification.doctor.phone_2', '+91 9967967977'));
        
        // Initialize Email Service
        $this->emailService = $emailService;
        $this->whatsappService = new WhatsAppNotificationService();
        $this->smsService = new SMSService();
        
        
        // Log configuration for debugging
        Log::info('Notification Service initialized with:');
        Log::info('Doctor Email: ' . $this->doctorEmail);
        Log::info('Doctor Phone: ' . $this->doctorPhone);
        Log::info('Doctor Phone 2: ' . $this->doctorPhone2);
        Log::info('MAIL_USERNAME: ' . env('MAIL_USERNAME', 'NOT_SET'));
        Log::info('MAIL_MAILER: ' . env('MAIL_MAILER', 'NOT_SET'));
        Log::info('MAIL_PASSWORD: ' . (env('MAIL_PASSWORD') ? '***SET***' : 'NOT_SET'));
    }

    /**
     * Format phone number for WhatsApp API
     * Ensures international format without spaces or special characters
     */
    private function formatPhoneNumber($phone)
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // If number starts with 0 and has 11 digits (like 08080326969), remove the 0 and add 91
        if (strlen($phone) == 11 && substr($phone, 0, 1) == '0') {
            $phone = '91' . substr($phone, 1);
        }
        // If number has 10 digits, assume Indian number and add 91
        elseif (strlen($phone) == 10) {
            $phone = '91' . $phone;
        }
        // If number starts with 91 but no +, keep as is
        elseif (strlen($phone) == 12 && substr($phone, 0, 2) == '91') {
            $phone = $phone; // Already in correct format for Whapi.Cloud
        }
        // If number has + at the beginning, remove it
        elseif (substr($phone, 0, 1) == '+') {
            $phone = substr($phone, 1);
        }
        
        return $phone;
    }

    public function sendAppointmentNotification($appointment)
    {
        Log::info('Starting appointment notification process for appointment: ' . $appointment->id);
        Log::info('Patient phone: ' . $appointment->phone);
        
        // Send to Doctor
        $this->sendEmailToDoctor($appointment);
        $this->sendWhatsAppToDoctor($appointment);
        $this->sendSMSToDoctor($appointment);
        
        // Send to Customer
        $this->sendEmailToCustomer($appointment);
        $this->sendWhatsAppToCustomer($appointment);
        $this->sendSMSToCustomer($appointment);
        
        Log::info('Completed appointment notification process for appointment: ' . $appointment->id);
    }

    public function sendEmailToDoctor($appointment)
    {
        try {
            // Use EmailService for doctor notification
            $success = $this->emailService->sendAppointmentRequestToDoctor($appointment);
            
            if ($success) {
                Log::info('Doctor email notification sent successfully for appointment: ' . $appointment->id);
            } else {
                Log::info('Doctor email notification used fallback for appointment: ' . $appointment->id);
            }
            
        } catch (\Exception $e) {
            Log::error('Doctor email notification failed: ' . $e->getMessage());
        }
    }

    public function sendEmailToCustomer($appointment)
    {
        try {
            // Use EmailService for customer notification
            $success = $this->emailService->sendRequestReceivedToPatient($appointment);
            
            if ($success) {
                Log::info('Customer email notification sent successfully for appointment: ' . $appointment->id);
            } else {
                Log::info('Customer email notification used fallback for appointment: ' . $appointment->id);
            }
            
        } catch (\Exception $e) {
            Log::error('Customer email notification failed: ' . $e->getMessage());
        }
    }



    public function sendSMSToDoctor($appointment)
    {
        try {
            $success = $this->smsService->sendAppointmentToDoctor($appointment);
            
            if ($success) {
                Log::info('Doctor SMS notification sent successfully for appointment: ' . $appointment->id);
            } else {
                Log::info('Doctor SMS notification failed for appointment: ' . $appointment->id);
            }
            
        } catch (\Exception $e) {
            Log::error('Doctor SMS notification failed: ' . $e->getMessage());
        }
    }

    public function sendWhatsAppToDoctor($appointment)
    {
        if ($this->whatsappService) {
            return $this->whatsappService->sendAppointmentToDoctor($appointment);
        }
        
        Log::info("WhatsApp service not available - skipping doctor WhatsApp notification");
        return false;
    }

    public function sendSMSToCustomer($appointment)
    {
        try {
            Log::info('Attempting to send SMS to patient for appointment: ' . $appointment->id);
            Log::info('Patient phone: ' . $appointment->phone);
            
            $success = $this->smsService->sendAppointmentRequestToPatient($appointment);
            
            if ($success) {
                Log::info('Customer SMS notification sent successfully for appointment: ' . $appointment->id);
            } else {
                Log::info('Customer SMS notification failed for appointment: ' . $appointment->id);
            }
            
        } catch (\Exception $e) {
            Log::error('Customer SMS notification failed: ' . $e->getMessage());
        }
    }

    public function sendWhatsAppToCustomer($appointment)
    {
        if ($this->whatsappService) {
            return $this->whatsappService->sendAppointmentToPatient($appointment);
        }
        
        Log::info("WhatsApp service not available - skipping customer WhatsApp notification");
        return false;
    }

}
