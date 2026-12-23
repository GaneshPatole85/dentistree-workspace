<?php

namespace App\Services;

use App\Models\Appointment;
use App\Support\PhoneFormatter;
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

    public function __construct(
        EmailService $emailService,
        ?WhatsAppNotificationService $whatsappService = null,
        ?SMSService $smsService = null
    ) {
        $this->doctorEmail = config('notification.doctor.email', 'dentistreeimplantcentre@gmail.com');
        $this->doctorPhone = $this->formatPhoneNumber(config('notification.doctor.phone', '+91 9869331061'));
        $this->doctorPhone2 = $this->formatPhoneNumber(config('notification.doctor.phone_2', '+91 9967967977'));

        $this->emailService = $emailService;
        $this->whatsappService = $whatsappService ?? new WhatsAppNotificationService();
        $this->smsService = $smsService ?? new SMSService();

        Log::info('Notification Service initialized', [
            'doctor_email' => $this->doctorEmail,
            'mail_default' => config('mail.default'),
            'sms_enabled' => config('sms.enabled'),
        ]);
    }

    private function formatPhoneNumber($phone)
    {
        return PhoneFormatter::normalize($phone);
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
