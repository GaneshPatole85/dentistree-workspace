@extends('layouts.app')

@section('title', ucfirst($action ?? 'Action') . ' Appointment - Dentistree Dental & Implant Studio')

@section('content')
<section class="appointment-section" style="padding: 60px 16px;">
  <div class="container" style="max-width: 640px; margin: 0 auto;">
    <div style="background: #ffffff; border-radius: 16px; padding: 32px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0;">
      @if(!empty($alreadyProcessed))
        <div style="text-align: center;">
          <div style="font-size: 40px; margin-bottom: 12px;">ℹ️</div>
          <h2 style="color: #0b3d91; margin-bottom: 10px;">Appointment Already {{ ucfirst($processedStatusLabel ?? $appointment->status) }}</h2>
          <p style="color: #475569; line-height: 1.6; margin-bottom: 24px;">
            Appointment <strong>#{{ $appointment->id }}</strong> for <strong>{{ $appointment->first_name }} {{ $appointment->last_name }}</strong>
            has already been marked as <strong>{{ strtoupper($processedStatusLabel ?? $appointment->status) }}</strong>. No duplicate update or notification was sent.
          </p>
          <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            @if(!empty($undoUrl))
              <a href="{{ $undoUrl }}" style="display: inline-block; padding: 12px 24px; border-radius: 8px; text-decoration: none; background: #b45309; color: #ffffff; font-weight: 700;">
                Undo Completed Status
              </a>
            @endif
            <a href="{{ route('home') }}" class="btn-primary" style="display: inline-block; padding: 12px 24px; border-radius: 8px; text-decoration: none;">
              Return to Home
            </a>
          </div>
        </div>
      @elseif(!empty($tooEarly))
        <div style="text-align: center;">
          <div style="font-size: 40px; margin-bottom: 12px;">🗓️</div>
          <h2 style="color: #b45309; margin-bottom: 10px;">Too Early to Mark Completed</h2>
          <p style="color: #475569; line-height: 1.6; margin-bottom: 24px;">
            Appointment <strong>#{{ $appointment->id }}</strong> for <strong>{{ $appointment->first_name }} {{ $appointment->last_name }}</strong>
            is scheduled for <strong>{{ \Carbon\Carbon::parse($appointment->preferred_date)->format('M j, Y') }}</strong>.
            You can mark it as completed only on or after the appointment date (Asia/Kolkata time).
          </p>
          <a href="{{ route('home') }}" class="btn-primary" style="display: inline-block; padding: 12px 24px; border-radius: 8px; text-decoration: none;">
            Return to Home
          </a>
        </div>
      @else
        <div style="text-align: center; margin-bottom: 24px;">
          @php
            $actionTitle = match ($action) {
                'confirm' => 'Confirm Appointment Request?',
                'complete' => 'Mark Appointment as Completed?',
                'undo' => 'Undo Completed Status?',
                default => 'Cancel Appointment Request?',
            };
            $actionColor = match ($action) {
                'confirm' => '#059669',
                'complete' => '#1a5dc8',
                'undo' => '#b45309',
                default => '#dc2626',
            };
            $actionBtnText = match ($action) {
                'confirm' => 'Yes, Confirm Appointment',
                'complete' => 'Yes, Mark as Completed',
                'undo' => 'Yes, Undo Completed Status',
                default => 'Yes, Cancel Appointment',
            };
          @endphp
          <h2 style="color: {{ $actionColor }}; margin-bottom: 8px;">
            {{ $actionTitle }}
          </h2>
          <p style="color: #475569;">Please review the patient details below and click the button to finalize.</p>
        </div>

        <div style="background: #f8fafc; border-radius: 10px; padding: 20px; margin-bottom: 24px; border: 1px solid #e2e8f0;">
          <p style="margin: 6px 0;"><strong>Appointment ID:</strong> #{{ $appointment->id }}</p>
          <p style="margin: 6px 0;"><strong>Patient:</strong> {{ $appointment->first_name }} {{ $appointment->last_name }}</p>
          @if($appointment->preferred_date)
            <p style="margin: 6px 0;"><strong>Preferred Date:</strong> {{ \Carbon\Carbon::parse($appointment->preferred_date)->format('M j, Y') }}</p>
          @endif
          @if($appointment->preferred_time_slot)
            <p style="margin: 6px 0;"><strong>Preferred Time:</strong> {{ $appointment->preferred_time_slot }}</p>
          @endif
          <p style="margin: 6px 0;"><strong>Phone:</strong> {{ $appointment->phone }}</p>
          @if($appointment->email)
            <p style="margin: 6px 0;"><strong>Email:</strong> {{ $appointment->email }}</p>
          @endif
          @if($appointment->message)
            <p style="margin: 6px 0;"><strong>Message:</strong> {{ $appointment->message }}</p>
          @endif
        </div>

        <form method="POST" action="{{ $postUrl }}" style="text-align: center;">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">
          <button type="submit" style="background: {{ $actionColor }}; color: #ffffff; border: none; padding: 14px 28px; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer;">
            {{ $actionBtnText }}
          </button>
        </form>
      @endif
    </div>
  </div>
</section>
@endsection
