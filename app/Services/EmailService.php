<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class EmailService
{
    /**
     * Send appointment request email to doctor
     */
    public function sendAppointmentRequestToDoctor(Appointment $appointment)
    {
        try {
            $confirmUrl = $this->generateActionUrl('appointments.confirm', $appointment);
            $cancelUrl = $this->generateActionUrl('appointments.cancel', $appointment);
            
            $doctorEmail = config('notification.doctor.email', 'dentistreeimplantcentre@gmail.com');
            
            $fromAddress = config('mail.from.address') ?: $doctorEmail;
            $fromName = config('mail.from.name', 'Dentistree Dental Studio');

            Mail::send('emails.doctor-appointment-request', [
                'appointment' => $appointment,
                'confirmUrl' => $confirmUrl,
                'cancelUrl' => $cancelUrl
            ], function ($message) use ($appointment, $doctorEmail, $fromAddress, $fromName) {
                $message->to($doctorEmail)
                    ->subject("New Appointment Request - {$appointment->first_name} {$appointment->last_name}")
                    ->from($fromAddress, $fromName);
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
        if (empty($appointment->email)) {
            Log::info("Skipping patient confirmation email (no email) for appointment: {$appointment->id}");
            return false;
        }

        try {
            $fromAddress = config('mail.from.address') ?: config('notification.doctor.email');
            $fromName = config('mail.from.name', 'Dentistree Dental Studio');

            Mail::send('emails.patient-confirmation', [
                'appointment' => $appointment
            ], function ($message) use ($appointment, $fromAddress, $fromName) {
                $message->to($appointment->email)
                    ->subject("Appointment Confirmed - Dentistree Dental Studio")
                    ->from($fromAddress, $fromName);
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
            $fromAddress = config('mail.from.address') ?: $doctorEmail;
            $fromName = config('mail.from.name', 'Dentistree Dental Studio');

            Mail::send('emails.general-inquiry', [
                'data' => $data
            ], function ($message) use ($data, $doctorEmail, $fromAddress, $fromName) {
                $message->to($doctorEmail)
                    ->subject("General Inquiry - {$data['subject']} from {$data['name']}")
                    ->from($fromAddress, $fromName);
                if (!empty($data['email'])) {
                    $message->replyTo($data['email'], $data['name']);
                }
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
        if (empty($appointment->email)) {
            Log::info("Skipping patient cancellation email (no email) for appointment: {$appointment->id}");
            return false;
        }

        try {
            $fromAddress = config('mail.from.address') ?: config('notification.doctor.email');
            $fromName = config('mail.from.name', 'Dentistree Dental Studio');

            Mail::send('emails.patient-cancellation', [
                'appointment' => $appointment
            ], function ($message) use ($appointment, $fromAddress, $fromName) {
                $message->to($appointment->email)
                    ->subject("Appointment Cancelled - Dentistree Dental Studio")
                    ->from($fromAddress, $fromName);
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
        if (empty($appointment->email)) {
            Log::info("Skipping patient request received email (no email) for appointment: {$appointment->id}");
            return false;
        }

        try {
            $fromAddress = config('mail.from.address') ?: config('notification.doctor.email');
            $fromName = config('mail.from.name', 'Dentistree Dental Studio');

            Mail::send('emails.patient-request-received', [
                'appointment' => $appointment
            ], function ($message) use ($appointment, $fromAddress, $fromName) {
                $message->to($appointment->email)
                    ->subject("Appointment Request Received - Dentistree Dental Studio")
                    ->from($fromAddress, $fromName);
            });
            
            Log::info("Patient request received email sent successfully to: {$appointment->email}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Failed to send patient request received email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send doctor-only completion action email once an appointment is confirmed.
     */
    public function sendCompletionLinkToDoctor(Appointment $appointment): bool
    {
        try {
            $completeUrl = $this->generateDoctorActionUrl('appointments.complete', $appointment, $appointment->visit_token);
            $doctorEmail = config('notification.doctor.email', 'dentistreeimplantcentre@gmail.com');
            $fromAddress = config('mail.from.address') ?: $doctorEmail;
            $fromName = config('mail.from.name', 'Dentistree Dental Studio');

            Mail::send('emails.doctor-appointment-completion', [
                'appointment' => $appointment,
                'completeUrl' => $completeUrl,
            ], function ($message) use ($appointment, $doctorEmail, $fromAddress, $fromName) {
                $message->to($doctorEmail)
                    ->subject("Mark Visit Completed - {$appointment->first_name} {$appointment->last_name}")
                    ->from($fromAddress, $fromName);
            });

            Log::info("Doctor completion link email sent successfully to: {$doctorEmail}");
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send doctor completion link email: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate a signed, single-use action URL from .env notification config (falling back to APP_URL).
     */
    public function generateDoctorActionUrl(string $routeName, Appointment $appointment, ?string $explicitToken = null): string
    {
        return $this->generateActionUrl($routeName, $appointment, $explicitToken);
    }

    /**
     * Generate a signed, single-use action URL from .env notification config (falling back to APP_URL).
     */
    private function generateActionUrl(string $routeName, Appointment $appointment, ?string $explicitToken = null): string
    {
        $configKey = match ($routeName) {
            'appointments.confirm' => 'notification.appointment_actions.confirm_url',
            'appointments.cancel' => 'notification.appointment_actions.cancel_url',
            'appointments.complete' => 'notification.appointment_actions.complete_url',
            'appointments.complete.undo' => 'notification.appointment_actions.undo_url',
            default => null,
        };

        $configuredUrl = $configKey ? trim((string) config($configKey)) : '';
        $fallbackBaseUrl = trim((string) (config('app.url') ?: config('notification.app_url')));
        $targetUrl = $configuredUrl !== '' ? $configuredUrl : $fallbackBaseUrl;

        $tokenValue = $explicitToken ?? match ($routeName) {
            'appointments.complete' => $appointment->visit_token,
            'appointments.complete.undo' => $appointment->undo_token,
            default => $appointment->action_token,
        };

        $params = ['appointment' => $appointment->id];
        if (!empty($tokenValue)) {
            $params['token'] = $tokenValue;
        }

        if ($targetUrl !== '') {
            $resolvedTarget = str_replace(
                ['{id}', '{appointment}', '{token}'],
                [(string) $appointment->id, (string) $appointment->id, (string) ($tokenValue ?? '')],
                $targetUrl
            );

            $parsed = parse_url($resolvedTarget);
            $scheme = $parsed['scheme'] ?? '';
            $host = $parsed['host'] ?? '';
            $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
            $origin = ($scheme !== '' && $host !== '') ? "{$scheme}://{$host}{$port}" : '';
            $configuredPath = trim((string) ($parsed['path'] ?? ''), '/');
            $routePath = trim((string) parse_url(route($routeName, ['appointment' => $appointment->id], false), PHP_URL_PATH), '/');

            // If .env specifies a custom external/non-route URL, return it with token/signature query params
            if ($configuredPath !== '' && $configuredPath !== $routePath) {
                $query = [];
                if (!empty($parsed['query'])) {
                    parse_str($parsed['query'], $query);
                }
                if (!empty($tokenValue) && !str_contains($targetUrl, '{token}')) {
                    $query['token'] = $tokenValue;
                }
                $baseWithoutQuery = strtok($resolvedTarget, '?');
                $urlBeforeSig = $baseWithoutQuery . (!empty($query) ? '?' . http_build_query($query) : '');
                $rawKey = (string) config('app.key');
                $signingKey = str_starts_with($rawKey, 'base64:') ? (base64_decode(substr($rawKey, 7), true) ?: $rawKey) : $rawKey;
                $query['signature'] = hash_hmac('sha256', $urlBeforeSig, $signingKey);

                return $baseWithoutQuery . '?' . http_build_query($query);
            }

            $baseRoot = $origin !== '' ? $origin : rtrim($resolvedTarget, '/');
            if ($baseRoot !== '') {
                URL::forceRootUrl($baseRoot);
                if (str_starts_with($baseRoot, 'https://')) {
                    URL::forceScheme('https');
                }
            }
        }

        try {
            return URL::signedRoute($routeName, $params);
        } finally {
            URL::forceRootUrl(null);
            if (!app()->environment('production')) {
                URL::forceScheme(null);
            }
        }
    }

    /**
     * Check if email is properly configured
     */
    public function isEmailConfigured()
    {
        $mailer = config('mail.default');

        if (in_array($mailer, ['log', 'array', null], true)) {
            return false;
        }

        if ($mailer === 'smtp') {
            return !empty(config('mail.mailers.smtp.username')) &&
                   !empty(config('mail.mailers.smtp.password'));
        }

        return true;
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
