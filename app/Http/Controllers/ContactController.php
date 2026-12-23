<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Services\DoctorNotificationService;
use App\Services\EmailService;

class ContactController extends Controller
{
    protected $notificationService;
    protected $emailService;

    public function __construct(DoctorNotificationService $notificationService, EmailService $emailService)
    {
        $this->notificationService = $notificationService;
        $this->emailService = $emailService;
    }

    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^[6-9][0-9]{9}$/|max:10',
            'email' => 'nullable|email|max:255',
            'subject' => 'required|string|in:appointment,consultation,emergency,general,feedback',
            'message' => 'required|string|max:1000'
        ]);

        // Split name into first and last name
        $nameParts = explode(' ', trim($validated['name']), 2);
        $firstName = $nameParts[0];
        $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

        $isAppointmentRelated = in_array($validated['subject'], ['appointment', 'consultation', 'emergency']);
        
        if ($isAppointmentRelated) {
            // Create appointment record
            $appointment = Appointment::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'age' => null, // Not provided in contact form
                'gender' => null, // Not provided in contact form
                'preferred_date' => null, // Will be scheduled by clinic
                'preferred_time_slot' => null, // Will be scheduled by clinic
                'appointment_type' => 'consultation', // Default to consultation
                'urgency' => 'routine', // Default to routine
                'message' => $validated['message'],
                'agreed_to_contact' => true,
                'status' => 'pending'
            ]);

            $notificationService = $this->notificationService;
            dispatch(function () use ($appointment, $notificationService) {
                $notificationService->sendAppointmentNotification($appointment);
            })->afterResponse();

            return redirect()->route('contact')
                ->with('success', 'Appointment request submitted successfully! We will contact you shortly to confirm your appointment.');
        } else {
            // Handle general inquiry
            $this->emailService->sendGeneralInquiry($validated);
            
            return redirect()->route('contact')
                ->with('success', 'Your message has been sent successfully! We will get back to you soon.');
        }
    }
}
