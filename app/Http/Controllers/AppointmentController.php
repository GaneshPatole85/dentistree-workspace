<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Services\DoctorNotificationService;
use App\Services\EmailService;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    protected $notificationService;

    public function __construct(DoctorNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            // Personal Information
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|regex:/^[6-9][0-9]{9}$/|max:10',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            
            // Appointment Details
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time_slot' => 'required|string|max:255',
            'appointment_type' => 'required|string|in:consultation,cleaning,implant,root_canal,orthodontics,cosmetic,emergency,other',
            'urgency' => 'required|string|in:routine,urgent,emergency',
            
            // Medical Information (removed - columns deleted from database)
            
            // Additional Information
            'message' => 'nullable|string|max:2000',
            
            // Legacy fields
            'agreed_to_contact' => 'nullable|boolean',
            'agree_terms' => 'nullable|boolean'
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'age.required' => 'Age is required.',
            'age.min' => 'Age must be at least 1 year.',
            'age.max' => 'Age cannot exceed 120 years.',
            'gender.required' => 'Please select your gender.',
            'preferred_date.required' => 'Preferred date is required.',
            'preferred_date.after_or_equal' => 'Appointment date cannot be in the past.',
            'preferred_time_slot.required' => 'Please select a preferred time slot.',
            'appointment_type.required' => 'Please select appointment type.',
            'urgency.required' => 'Please select urgency level.',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            // Check if request is AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()->all()
                ], 422);
            }
            
            // For regular form submissions
            return redirect()->route('appointment')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        // Set default value for agreed_to_contact
        $validated['agreed_to_contact'] = $request->has('agreed_to_contact');

        $appointment = Appointment::create($validated);

        // Send notifications to doctor
        // $this->notificationService->sendAppointmentNotification($appointment);
       

// dispatch(function() use ($appointment) {
//     $this->notificationService->sendAppointmentNotification($appointment);
// })->afterResponse();



$notificationService = $this->notificationService;
dispatch(function() use ($appointment, $notificationService) {
    $notificationService->sendAppointmentNotification($appointment);
})->afterResponse();

        // Check if request is AJAX (from home page form)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Appointment request submitted successfully! We will contact you shortly to confirm your appointment.'
            ]);
        }

        // For regular form submissions (from appointment page)
        return redirect()->route('appointment')
            ->with('success', 'Appointment request submitted successfully! We will contact you shortly to confirm your appointment.');
    }

    /**
     * Confirm appointment (from email link)
     */
    public function confirm(Appointment $appointment)
    {
        try {
            $appointment->update([
                'status' => 'confirmed',
                'confirmed_at' => now()
            ]);

            $emailService = new EmailService();
            $emailService->sendConfirmationToPatient($appointment);
            
            // Send SMS confirmation to patient
            $smsService = new \App\Services\SMSService();
            $smsService->sendConfirmationToPatient($appointment);

            Log::info("Appointment {$appointment->id} confirmed by doctor");

            return redirect()->route('home')
                ->with('success', 'Appointment confirmed successfully! Patient has been notified.')
                ->withFragment('appointment');
        } catch (\Exception $e) {
            Log::error("Failed to confirm appointment {$appointment->id}: " . $e->getMessage());
            return redirect()->route('home')
                ->with('error', 'Failed to confirm appointment. Please try again.')
                ->withFragment('appointment');
        }
    }

    /**
     * Cancel appointment (from email link)
     */
    public function cancel(Appointment $appointment)
    {
        try {
            $appointment->update([
                'status' => 'cancelled',
                'cancelled_at' => now()
            ]);

            $emailService = new EmailService();
            $emailService->sendCancellationToPatient($appointment);

            Log::info("Appointment {$appointment->id} cancelled by doctor");

            return redirect()->route('home')
                ->with('success', 'Appointment cancelled successfully! Patient has been notified.')
                ->withFragment('appointment');
        } catch (\Exception $e) {
            Log::error("Failed to cancel appointment {$appointment->id}: " . $e->getMessage());
            return redirect()->route('home')
                ->with('error', 'Failed to cancel appointment. Please try again.')
                ->withFragment('appointment');
        }
    }
}
