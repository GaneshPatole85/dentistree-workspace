<?php

namespace App\Services;

use App\Models\Appointment;
use App\Support\PhoneFormatter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class SMSService
{
    private $apiUrl;
    private $username;
    private $password;
    private $apiKey;
    private $senderId;
    private $route;
    private $enabled;

    public function __construct()
    {
        $this->apiUrl = config('sms.providers.designhost.api_url', 'http://sms.designhost.in/api/mt/SendSMS');
        $this->username = config('sms.providers.designhost.username');
        $this->password = config('sms.providers.designhost.password');
        $this->apiKey = config('sms.providers.designhost.api_key');
        $this->senderId = config('sms.providers.designhost.sender_id', 'MSGSMS');
        $this->route = config('sms.providers.designhost.route', 'Default1');
        $this->enabled = filter_var(config('sms.enabled', true), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Send SMS notification to doctor for new appointment
     */
    public function sendAppointmentToDoctor($appointment)
    {
        try {
            $doctorPhones = $this->getDoctorPhoneNumbers();
            if (empty($doctorPhones)) {
                Log::warning('No doctor phone numbers configured for SMS');
                return false;
            }

            $message = $this->formatAppointmentMessage($appointment);
            $success = false;

            // Send to both doctor numbers
            foreach ($doctorPhones as $phone) {
                $result = $this->sendSMS($phone, $message);
                if ($result) {
                    $success = true;
                }
            }

            return $success;

        } catch (\Exception $e) {
            Log::error('Failed to send SMS to doctor: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS to patient for appointment request
     */
    public function sendAppointmentRequestToPatient($appointment)
    {
        try {
            Log::info('SMSService: Processing patient SMS for appointment: ' . $appointment->id);
            Log::info('SMSService: Patient phone from appointment: ' . $appointment->phone);
            
            if (!$appointment->phone) {
                Log::warning('SMSService: No patient phone number available for SMS');
                return false;
            }

            $message = $this->formatRequestMessage($appointment);
            $phoneNumber = $this->formatPhoneNumber($appointment->phone);
            
            Log::info('SMSService: Formatted phone number: ' . $phoneNumber);
            Log::info('SMSService: Message to send: ' . $message);
            
            return $this->sendSMS($phoneNumber, $message);

        } catch (\Exception $e) {
            Log::error('SMSService: Failed to send request SMS to patient: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS to patient for appointment confirmation
     */
    public function sendConfirmationToPatient($appointment)
    {
        try {
            if (!$appointment->phone) {
                Log::warning('No patient phone number available for SMS');
                return false;
            }

            $message = $this->formatConfirmationMessage($appointment);
            $phoneNumber = $this->formatPhoneNumber($appointment->phone);
            
            return $this->sendSMS($phoneNumber, $message);

        } catch (\Exception $e) {
            Log::error('Failed to send confirmation SMS to patient: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS using DesignHost API
     */
    private function sendSMS($phoneNumber, $message)
    {
        if (!$this->enabled) {
            Log::info("SMS disabled (SMS_ENABLED=false) - skipping SMS to {$phoneNumber}");
            return false;
        }

        if (!$this->isConfigured()) {
            Log::warning('SMS service not properly configured');
            return false;
        }

        $params = [
            'user' => $this->username,
            'password' => $this->password,
            'senderid' => $this->senderId,
            'channel' => 'Promo',
            'DCS' => '0',
            'flashsms' => '0',
            'number' => $phoneNumber,
            'text' => $message,
            'route' => $this->route,
        ];

        try {
            $maskedParams = $params;
            $maskedParams['password'] = '***MASKED***';

            Log::info("Sending SMS to: {$phoneNumber}");
            Log::info("SMS API URL: {$this->apiUrl}");
            Log::info("SMS Params: " . json_encode($maskedParams));

            $response = Http::asForm()->post($this->apiUrl, $params);

            if ($response->successful()) {
                $responseData = json_decode($response->body(), true);
                Log::info('SMS API response: ' . $response->body());
                
                // Check for actual delivery status
                if (isset($responseData['ErrorCode']) && $responseData['ErrorCode'] == '0') {
                    Log::info('✅ SMS sent and delivered successfully');
                    return true;
                } else {
                    $errorMsg = $responseData['ErrorMessage'] ?? 'Unknown error';
                    Log::error('❌ SMS delivery failed: ' . $errorMsg);
                    return false;
                }
            } else {
                Log::error('SMS API failed with status: ' . $response->status());
                Log::error('SMS API response: ' . $response->body());
                return false;
            }

        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Format appointment message for doctor
     */
    private function formatAppointmentMessage($appointment)
    {
        $patientName = trim($appointment->first_name . ' ' . $appointment->last_name);
        $date = date('d M', strtotime($appointment->preferred_date));
        $time = $appointment->preferred_time_slot;

        return "New Appointment: {$patientName} booked on {$date} at {$time}";
    }

    /**
     * Format request message for patient
     */
    private function formatRequestMessage($appointment)
    {
        $patientName = $appointment->first_name;
        $date = date('d M Y', strtotime($appointment->preferred_date));
        $time = $appointment->preferred_time_slot;

        return "Dear {$patientName}, we received your appointment request for {$date} at {$time}. We will contact you soon to confirm. Thank you!";
    }

    /**
     * Format confirmation message for patient
     */
    private function formatConfirmationMessage($appointment)
    {
        $patientName = $appointment->first_name;
        $date = date('d M Y', strtotime($appointment->preferred_date));
        $time = $appointment->preferred_time_slot;

        return "Dear {$patientName}, your appointment is confirmed on {$date} at {$time}. Thank you!";
    }

    /**
     * Get doctor's phone numbers from configuration
     */
    private function getDoctorPhoneNumbers()
    {
        $phones = [];

        $phone1 = config('notification.doctor.phone');
        $phone2 = config('notification.doctor.phone_2');

        if ($phone1) {
            $phones[] = $this->formatPhoneNumber($phone1);
        }

        if ($phone2) {
            $phones[] = $this->formatPhoneNumber($phone2);
        }

        return array_values(array_filter(array_unique($phones)));
    }

    /**
     * Format phone number for API (remove spaces, ensure country code)
     */
    private function formatPhoneNumber($phone)
    {
        return PhoneFormatter::normalize($phone);
    }

    /**
     * Check if SMS service is properly configured
     */
    private function isConfigured()
    {
        return $this->enabled &&
               !empty($this->username) &&
               !empty($this->password) &&
               !empty($this->senderId);
    }
}
