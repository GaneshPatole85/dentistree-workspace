<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Appointment as Completed - Dentistree Dental & Implant Studio</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background-color: #f4f7f9; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <div style="background: linear-gradient(135deg, #1a5dc8, #0b3d91); color: white; padding: 28px 30px; text-align: center;">
            <h1 style="margin: 0; font-size: 22px; font-weight: 700;">🦷 Appointment Confirmed — Completion Link</h1>
            <p style="margin: 8px 0 0 0; opacity: 0.9; font-size: 14px;">Doctor-only action link after patient visits the clinic</p>
        </div>
        <div style="padding: 28px 30px;">
            <div style="background: #f8fafc; border-radius: 8px; padding: 18px; margin-bottom: 22px; border-left: 4px solid #1a5dc8;">
                <p style="margin: 4px 0;"><strong>Patient:</strong> {{ $appointment->first_name }} {{ $appointment->last_name }}</p>
                <p style="margin: 4px 0;"><strong>Phone:</strong> {{ $appointment->phone }}</p>
                @if($appointment->preferred_date)
                    <p style="margin: 4px 0;"><strong>Appointment Date:</strong> {{ \Carbon\Carbon::parse($appointment->preferred_date)->format('M j, Y') }}</p>
                @endif
                @if($appointment->preferred_time_slot)
                    <p style="margin: 4px 0;"><strong>Time Slot:</strong> {{ $appointment->preferred_time_slot }}</p>
                @endif
            </div>

            <p style="color: #475569; font-size: 14px; margin-bottom: 22px;">
                Once the patient has completed their visit on or after the scheduled date (IST), click below to review details and mark this appointment as completed. Do not forward this link to the patient.
            </p>

            <div style="text-align: center; margin: 24px 0;">
                <a href="{{ $completeUrl }}" style="display: inline-block; padding: 14px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; background: #1a5dc8; color: #ffffff !important;"><span style="color: #ffffff !important;">✓ Mark Appointment Completed</span></a>
            </div>
        </div>
    </div>
</body>
</html>
