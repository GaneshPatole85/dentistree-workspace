<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WhatsAppNotificationService
{
    private $apiUrl;
    private $appKey;
    private $authKey;

    public function __construct()
    {
        $this->apiUrl = config('notification.whatsapp.api_url');
        $this->appKey = config('notification.whatsapp.app_key');
        $this->authKey = config('notification.whatsapp.auth_key');
    }

    /**
     * Send WhatsApp message using wpbot.in API
     */
    public function sendMessage($to, $message): bool
    {
        Log::info("=== WhatsApp Message Attempt ===");
        Log::info("To: {$to}");
        Log::info("Message: " . substr($message, 0, 100) . "...");

        if (!$this->appKey || !$this->authKey) {
            Log::warning("WhatsApp not configured - app_key or auth_key missing");
            Log::info("WhatsApp to {$to}: {$message}");
            return false;
        }

        return $this->sendViaApi($to, $message);
    }

    /**
     * Send via wpbot.in API
     */
    private function sendViaApi($to, $message): bool
    {
        try {
            $response = Http::asForm()->post($this->apiUrl, [
                'app_key' => $this->appKey,
                'auth_key' => $this->authKey,
                'to' => $to,
                'message' => $message
            ]);

            Log::info("WhatsApp API Status: " . $response->status());
            $responseBody = $response->body();

            // Check if response is HTML (error page) instead of JSON
            if (strpos($responseBody, '<html') !== false) {
                Log::error("❌ WhatsApp API returned HTML error page");
                Log::info("FALLBACK: WhatsApp message logged instead of sent");
                Log::info("WhatsApp to {$to}: {$message}");
                return false;
            }

            if ($response->successful()) {
                Log::info("✅ WhatsApp message sent successfully!");
                return true;
            } else {
                Log::error("❌ WhatsApp API failed with status: " . $response->status());
                Log::info("FALLBACK: WhatsApp message logged instead of sent");
                Log::info("WhatsApp to {$to}: {$message}");
                return false;
            }

        } catch (\Exception $e) {
            Log::error("❌ WhatsApp API Exception: " . $e->getMessage());
            Log::info("FALLBACK: WhatsApp message logged instead of sent");
            Log::info("WhatsApp to {$to}: {$message}");
            return false;
        }
    }

    /**
     * Send appointment notification to doctor
     */
    public function sendAppointmentToDoctor(Appointment $appointment): bool
    {
        $doctorPhone1 = config('notification.doctor.phone', '+91 9869331061');
        $doctorPhone2 = config('notification.doctor.phone_2', '+91 9967967977');
        
        $doctorPhone1 = $this->formatPhoneNumber($doctorPhone1);
        $doctorPhone2 = $this->formatPhoneNumber($doctorPhone2);
        
        $message = $this->getDoctorAppointmentTemplate($appointment);
        
        // Send to both doctor numbers
        $sent1 = $this->sendMessage($doctorPhone1, $message);
        $sent2 = $this->sendMessage($doctorPhone2, $message);
        
        // Return true if at least one was sent successfully
        return $sent1 || $sent2;
    }

    /**
     * Send appointment notification to patient
     */
    public function sendAppointmentToPatient(Appointment $appointment): bool
    {
        $patientPhone = $this->formatPhoneNumber($appointment->phone);
        $message = $this->getPatientAppointmentTemplate($appointment);
        return $this->sendMessage($patientPhone, $message);
    }

    /**
     * Format phone number for WhatsApp API
     */
    private function formatPhoneNumber($phone): string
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
            $phone = $phone;
        }
        // If number has + at the beginning, remove it
        elseif (substr($phone, 0, 1) == '+') {
            $phone = substr($phone, 1);
        }
        
        return $phone;
    }

    /**
     * Get WhatsApp message template for doctor
     */
    private function getDoctorAppointmentTemplate(Appointment $appointment): string
    {
        return "New appointment details:

Patient: {$appointment->first_name} {$appointment->last_name}
Phone: {$appointment->phone}
Email: {$appointment->email}
Time: {$appointment->preferred_time_slot}
Message: {$appointment->message}

Please check your email for appointment management.
Dentistree Dental & Implant Studio";
    }

    /**
     * Get WhatsApp message template for patient
     */
    private function getPatientAppointmentTemplate(Appointment $appointment): string
    {
        return "📋 Appointment Request Received

Dear {$appointment->first_name},

Thank you for choosing Dentistree Dental Studio!

Your appointment request has been received
Preferred Time: {$appointment->preferred_time_slot}
Our team will contact you soon to confirm

For urgent queries:
9869331061 / 9967967977

Dentistree Dental & Implant Studio
Ghatkopar, Mumbai

We look forward to serving you!";
    }

    /**
     * Check if WhatsApp is properly configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->appKey) && !empty($this->authKey);
    }
}