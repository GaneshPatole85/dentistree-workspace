<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Appointment Request - Dentistree Dental Studio</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #1a5dc8 0%, #0b3d91 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .section-title {
            color: #1a5dc8;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .patient-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            align-items: center;
        }
        .detail-row:last-child {
            margin-bottom: 0;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
            width: 120px;
            flex-shrink: 0;
        }
        .detail-value {
            color: #333;
            font-weight: 500;
        }
        .actions-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 8px;
            padding: 30px;
            margin: 30px 0;
            text-align: center;
        }
        .actions-title {
            color: #dc3545;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .button-container {
            display: inline-block;
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin: 0 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn-confirm {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }
        .btn-cancel {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }
        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }
        .instructions {
            color: #666;
            font-size: 14px;
            margin-top: 20px;
            line-height: 1.6;
        }
        .footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            text-align: center;
            border-top: 2px solid #1a5dc8;
        }
        .clinic-info {
            color: #333;
            font-size: 14px;
            line-height: 1.8;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .appointment-meta {
            background: #e3f2fd;
            border-radius: 6px;
            padding: 15px;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
            border-left: 4px solid #1a5dc8;
        }
        .meta-item {
            margin-bottom: 5px;
        }
        .meta-item:last-child {
            margin-bottom: 0;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 8px;
            }
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .detail-label {
                margin-bottom: 5px;
            }
            .btn {
                display: block;
                margin: 8px 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🦷 New Appointment Request</h1>
            <p>Patient appointment requires your attention</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Patient Details -->
            <div class="section-title">Patient Information</div>
            <div class="patient-details">
                <div class="detail-row">
                    <div class="detail-label"> Name:</div>
                    <div class="detail-value">{{ $appointment->first_name }} {{ $appointment->last_name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">📅 Submitted:</div>
                    <div class="detail-value">{{ $appointment->created_at->setTimezone('Asia/Kolkata')->format('M j, Y - g:i A') }} IST</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email:</div>
                    <div class="detail-value">{{ $appointment->email }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label"> Phone:</div>
                    <div class="detail-value">{{ $appointment->phone }}</div>
                </div>
                @if($appointment->preferred_date)
                <div class="detail-row">
                    <div class="detail-label"> Preferred Date:</div>
                    <div class="detail-value">{{ \Carbon\Carbon::parse($appointment->preferred_date)->format('M j, Y') }}</div>
                </div>
                @endif
                @if($appointment->preferred_time_slot)
                <div class="detail-row">
                    <div class="detail-label"> Preferred Time:</div>
                    <div class="detail-value">{{ $appointment->preferred_time_slot }}</div>
                </div>
                @endif
                @if($appointment->message)
                <div class="detail-row">
                    <div class="detail-label"> Message:</div>
                    <div class="detail-value">{{ $appointment->message }}</div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="actions-section">
                <div class="actions-title">🔴 Quick Actions</div>
                <div class="button-container">
                    <a href="{{ $confirmUrl }}" class="btn btn-confirm" style="display: inline-block; padding: 14px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; margin: 4px 8px; background: #059669; color: #ffffff !important;"><span style="color: #ffffff !important;">✅ Confirm Appointment</span></a>
                    <a href="{{ $cancelUrl }}" class="btn btn-cancel" style="display: inline-block; padding: 14px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; margin: 4px 8px; background: #dc2626; color: #ffffff !important;"><span style="color: #ffffff !important;">❌ Cancel Appointment</span></a>
                </div>
                <div class="instructions">
                    Please click one of the buttons above to confirm or cancel this appointment.<br>
                    The patient will automatically receive a confirmation/cancellation email based on your action.
                </div>
            </div>

            <!-- Appointment Meta -->
            <div class="appointment-meta">
                <div class="meta-item"><strong>Appointment ID:</strong> #{{ $appointment->id }}</div>
                <div class="meta-item"><strong>Received:</strong> {{ $appointment->created_at->setTimezone('Asia/Kolkata')->format('M j, Y - g:i A') }} IST</div>
                <div class="meta-item"><strong>Status:</strong> <span style="color: #f59e0b;">⏳ Pending Confirmation</span></div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="clinic-info">
                <strong>Dentistree Dental & Implant Studio</strong><br>
                📍 Sandu Sanskar, Block No. 24, Beside Central Bank, Near Lenskart<br>
                📍 Sarvodaya Signal, Ghatkopar (W), Mumbai - 400 086<br>
                📞 9869331061 / 9967967977<br>
                📧 omprakashgajre124@gmail.com
            </div>
        </div>
    </div>
</body>
</html>
