<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Services\DoctorNotificationService;
use App\Services\EmailService;
use App\Services\SMSService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    protected $notificationService;
    protected $emailService;
    protected $smsService;

    public function __construct(
        DoctorNotificationService $notificationService,
        EmailService $emailService,
        SMSService $smsService
    ) {
        $this->notificationService = $notificationService;
        $this->emailService = $emailService;
        $this->smsService = $smsService;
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

        $notificationService = $this->notificationService;
        dispatch(function () use ($appointment, $notificationService) {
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
     * Render scanner-safe confirmation page before confirming appointment.
     */
    public function showConfirm(Request $request, Appointment $appointment)
    {
        return $this->renderActionConfirmationPage($request, $appointment, 'confirm');
    }

    /**
     * Render scanner-safe confirmation page before cancelling appointment.
     */
    public function showCancel(Request $request, Appointment $appointment)
    {
        return $this->renderActionConfirmationPage($request, $appointment, 'cancel');
    }

    /**
     * Confirm appointment (single-use POST from confirmation page).
     */
    public function confirm(Request $request, Appointment $appointment)
    {
        return $this->processAppointmentAction($request, $appointment, 'confirmed');
    }

    /**
     * Cancel appointment (single-use POST from confirmation page).
     */
    public function cancel(Request $request, Appointment $appointment)
    {
        return $this->processAppointmentAction($request, $appointment, 'cancelled');
    }

    /**
     * Render scanner-safe confirmation page before marking a confirmed appointment as completed.
     */
    public function showComplete(Request $request, Appointment $appointment)
    {
        if ($appointment->isCompleted()) {
            $undoUrl = !empty($appointment->undo_token)
                ? $this->emailService->generateDoctorActionUrl('appointments.complete.undo', $appointment, $appointment->undo_token)
                : null;

            return view('appointments.action-confirm', [
                'appointment' => $appointment,
                'action' => 'complete',
                'alreadyProcessed' => true,
                'processedStatusLabel' => 'completed',
                'undoUrl' => $undoUrl,
            ]);
        }

        if ($appointment->status !== 'confirmed') {
            abort(403, 'Only confirmed appointments can be marked as completed.');
        }

        $token = (string) $request->query('token', '');
        if (empty($appointment->visit_token) || !hash_equals((string) $appointment->visit_token, $token)) {
            abort(403, 'Invalid or expired completion link.');
        }

        if (!$appointment->isOnOrAfterAppointmentDateIst()) {
            return response()->view('appointments.action-confirm', [
                'appointment' => $appointment,
                'action' => 'complete',
                'alreadyProcessed' => false,
                'tooEarly' => true,
            ], 403);
        }

        return view('appointments.action-confirm', [
            'appointment' => $appointment,
            'action' => 'complete',
            'alreadyProcessed' => false,
            'token' => $token,
            'postUrl' => route('appointments.complete.execute', ['appointment' => $appointment->id]),
        ]);
    }

    /**
     * Mark a confirmed appointment as completed (single-use, idempotent, IST date checked).
     */
    public function markCompleted(Request $request, Appointment $appointment)
    {
        $token = (string) $request->input('token', '');

        $outcome = DB::transaction(function () use ($appointment, $token) {
            $locked = Appointment::whereKey($appointment->id)->lockForUpdate()->firstOrFail();

            if ($locked->isCompleted()) {
                return ['state' => 'already_completed', 'appointment' => $locked];
            }

            if ($locked->status !== 'confirmed') {
                return ['state' => 'not_confirmed', 'appointment' => $locked];
            }

            if (empty($locked->visit_token) || !hash_equals((string) $locked->visit_token, $token)) {
                return ['state' => 'invalid_token', 'appointment' => $locked];
            }

            if (!$locked->isOnOrAfterAppointmentDateIst()) {
                return ['state' => 'before_date', 'appointment' => $locked];
            }

            $now = now();
            $locked->update([
                'status' => 'completed',
                'completed_at' => $now,
                'visited_at' => $now,
                'visit_token' => null,
                'undo_token' => Str::random(64),
            ]);

            return ['state' => 'updated', 'appointment' => $locked->fresh()];
        });

        if ($outcome['state'] === 'not_confirmed') {
            abort(403, 'Only confirmed appointments can be marked as completed.');
        }

        if ($outcome['state'] === 'invalid_token') {
            abort(403, 'Invalid or expired completion token.');
        }

        if ($outcome['state'] === 'before_date') {
            abort(403, 'Appointments can only be marked completed on or after the scheduled date (Asia/Kolkata).');
        }

        $updated = $outcome['appointment'];
        Appointment::clearHappyPatientsCache();

        $undoUrl = !empty($updated->undo_token)
            ? $this->emailService->generateDoctorActionUrl('appointments.complete.undo', $updated, $updated->undo_token)
            : null;

        $msg = $outcome['state'] === 'already_completed'
            ? "Appointment #{$updated->id} was already marked as completed."
            : "Appointment #{$updated->id} marked as completed! Happy Patients count updated.";

        return redirect()->route('home')
            ->with('success', $msg)
            ->with('undoUrl', $undoUrl);
    }

    /**
     * Render confirmation screen before undoing a completed appointment.
     */
    public function showUndoComplete(Request $request, Appointment $appointment)
    {
        if (!$appointment->isCompleted()) {
            return view('appointments.action-confirm', [
                'appointment' => $appointment,
                'action' => 'undo',
                'alreadyProcessed' => true,
                'processedStatusLabel' => $appointment->status,
            ]);
        }

        $token = (string) $request->query('token', '');
        if (empty($appointment->undo_token) || !hash_equals((string) $appointment->undo_token, $token)) {
            abort(403, 'Invalid or expired undo link.');
        }

        return view('appointments.action-confirm', [
            'appointment' => $appointment,
            'action' => 'undo',
            'alreadyProcessed' => false,
            'token' => $token,
            'postUrl' => route('appointments.complete.undo.execute', ['appointment' => $appointment->id]),
        ]);
    }

    /**
     * Undo a mistaken completed visit and restore the appointment to confirmed status.
     */
    public function undoCompleted(Request $request, Appointment $appointment)
    {
        $token = (string) $request->input('token', '');

        $outcome = DB::transaction(function () use ($appointment, $token) {
            $locked = Appointment::whereKey($appointment->id)->lockForUpdate()->firstOrFail();

            if (!$locked->isCompleted()) {
                return ['state' => 'already_undone', 'appointment' => $locked];
            }

            if (empty($locked->undo_token) || !hash_equals((string) $locked->undo_token, $token)) {
                return ['state' => 'invalid_token', 'appointment' => $locked];
            }

            $locked->update([
                'status' => 'confirmed',
                'completed_at' => null,
                'visited_at' => null,
                'undo_token' => null,
                'visit_token' => Str::random(64),
            ]);

            return ['state' => 'undone', 'appointment' => $locked->fresh()];
        });

        if ($outcome['state'] === 'invalid_token') {
            abort(403, 'Invalid or expired undo token.');
        }

        $updated = $outcome['appointment'];
        Appointment::clearHappyPatientsCache();

        $completeUrl = !empty($updated->visit_token)
            ? $this->emailService->generateDoctorActionUrl('appointments.complete', $updated, $updated->visit_token)
            : null;

        $msg = $outcome['state'] === 'already_undone'
            ? "Appointment #{$updated->id} is not marked as completed."
            : "Completed status removed for Appointment #{$updated->id}. Happy Patients count updated.";

        return redirect()->route('home')
            ->with('success', $msg)
            ->with('completeUrl', $completeUrl);
    }

    private function renderActionConfirmationPage(Request $request, Appointment $appointment, string $action)
    {
        if ($appointment->status !== 'pending') {
            return view('appointments.action-confirm', [
                'appointment' => $appointment,
                'action' => $action,
                'alreadyProcessed' => true,
            ]);
        }

        $token = (string) $request->query('token', '');
        if (empty($appointment->action_token) || !hash_equals((string) $appointment->action_token, $token)) {
            abort(403, 'Invalid or expired appointment action link.');
        }

        $executeRoute = $action === 'confirm'
            ? 'appointments.confirm.execute'
            : 'appointments.cancel.execute';

        return view('appointments.action-confirm', [
            'appointment' => $appointment,
            'action' => $action,
            'alreadyProcessed' => false,
            'token' => $token,
            'postUrl' => route($executeRoute, ['appointment' => $appointment->id]),
        ]);
    }

    private function processAppointmentAction(Request $request, Appointment $appointment, string $targetStatus)
    {
        $token = (string) $request->input('token', '');
        $outcome = null;

        try {
            $outcome = DB::transaction(function () use ($appointment, $targetStatus, $token) {
                $locked = Appointment::whereKey($appointment->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== 'pending') {
                    return ['state' => 'already_processed', 'appointment' => $locked];
                }

                if (empty($locked->action_token) || !hash_equals((string) $locked->action_token, $token)) {
                    return ['state' => 'invalid_token', 'appointment' => $locked];
                }

                $timestampField = $targetStatus === 'confirmed' ? 'confirmed_at' : 'cancelled_at';
                $updateData = [
                    'status' => $targetStatus,
                    $timestampField => now(),
                    'action_token' => null,
                ];
                if ($targetStatus === 'confirmed') {
                    $updateData['visit_token'] = Str::random(64);
                }
                $locked->update($updateData);

                return ['state' => 'updated', 'appointment' => $locked->fresh()];
            });
        } catch (\Exception $e) {
            Log::error("Failed to update appointment {$appointment->id} to {$targetStatus}: " . $e->getMessage());
            return redirect()->route('home')
                ->with('error', "Failed to update appointment. Please try again.")
                ->withFragment('appointment');
        }

        if ($outcome['state'] === 'invalid_token') {
            abort(403, 'Invalid or expired appointment action token.');
        }

        $updated = $outcome['appointment'];

        if ($outcome['state'] === 'already_processed') {
            return redirect()->route('home')
                ->with('success', "Appointment #{$updated->id} was already {$updated->status}; no duplicate notification was sent.")
                ->withFragment('appointment');
        }

        if ($targetStatus === 'confirmed') {
            Appointment::clearHappyPatientsCache();
            $this->emailService->sendConfirmationToPatient($updated);
            $this->smsService->sendConfirmationToPatient($updated);
            $this->emailService->sendCompletionLinkToDoctor($updated);
            Log::info("Appointment {$updated->id} confirmed by doctor");
            $completeUrl = $this->emailService->generateDoctorActionUrl('appointments.complete', $updated, $updated->visit_token);
            return redirect()->route('home')
                ->with('success', 'Appointment confirmed successfully! Patient has been notified.')
                ->with('completeUrl', $completeUrl)
                ->withFragment('appointment');
        }

        Appointment::clearHappyPatientsCache();
        $this->emailService->sendCancellationToPatient($updated);
        Log::info("Appointment {$updated->id} cancelled by doctor");

        return redirect()->route('home')
            ->with('success', 'Appointment cancelled successfully! Patient has been notified.')
            ->withFragment('appointment');
    }
}
