<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Confirmed - Dentistree Dental Studio</title>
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
        .confirmation-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
        .section-title {
            color: #10b981;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .appointment-details {
            background: #f0fdf4;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px solid #10b981;
            box-shadow: 0 2px 10px rgba(16, 185, 129, 0.1);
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
            color: #059669;
            width: 120px;
            flex-shrink: 0;
        }
        .detail-value {
            color: #333;
            font-weight: 500;
        }
        .clinic-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .clinic-title {
            color: #1a5dc8;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .clinic-details {
            color: #666;
            font-size: 14px;
            line-height: 1.8;
        }
        .important-notes {
            background: #fef3c7;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #f59e0b;
        }
        .notes-title {
            color: #d97706;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .notes-title::before {
            content: "⚠️";
            margin-right: 8px;
        }
        .notes-list {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
            padding-left: 20px;
        }
        .notes-list li {
            margin-bottom: 8px;
        }
        .footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            text-align: center;
            border-top: 2px solid #10b981;
        }
        .doctor-signature {
            color: #333;
            font-size: 14px;
            line-height: 1.8;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .doctor-name {
            font-weight: 700;
            color: #1a5dc8;
            font-size: 16px;
            margin-bottom: 5px;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>✅ Appointment Confirmed</h1>
            <p>Your appointment has been successfully confirmed</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Confirmation Badge -->
            <div class="confirmation-badge">
                🎉 Your Appointment is CONFIRMED!
            </div>

            <!-- Appointment Details -->
            <div class="section-title">Appointment Details</div>
            <div class="appointment-details">
                <div class="detail-row">
                    <div class="detail-label">👤 Patient:</div>
                    <div class="detail-value">{{ $appointment->first_name }} {{ $appointment->last_name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">✅ Status:</div>
                    <div class="detail-value" style="color: #10b981; font-weight: 700;">CONFIRMED</div>
                </div>
                @if($appointment->preferred_date)
                <div class="detail-row">
                    <div class="detail-label">📅 Date:</div>
                    <div class="detail-value">{{ \Carbon\Carbon::parse($appointment->preferred_date)->format('M j, Y') }}</div>
                </div>
                @endif
                @if($appointment->preferred_time_slot)
                <div class="detail-row">
                    <div class="detail-label">⏰ Time:</div>
                    <div class="detail-value">{{ $appointment->preferred_time_slot }}</div>
                </div>
                @endif
                <div class="detail-row">
                    <div class="detail-label">📱 Phone:</div>
                    <div class="detail-value">{{ $appointment->phone }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">📧 Email:</div>
                    <div class="detail-value">{{ $appointment->email }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Confirmed:</div>
                    <div class="detail-value">{{ $appointment->confirmed_at ? $appointment->confirmed_at->setTimezone('Asia/Kolkata')->format('M j, Y - g:i A') . ' IST' : 'Just now' }}</div>
                </div>
            </div>

            <!-- Clinic Information -->
            <div class="section-title">Clinic Location</div>
            <div class="clinic-info">
                <div class="clinic-title">🦷 Dentistree Dental & Implant Studio</div>
                <div class="clinic-details">
                    <strong>Address:</strong><br>
                    Sandu Sanskar, Block No. 24, Beside Central Bank, Near Lenskart<br>
                    Sarvodaya Signal, Ghatkopar (W), Mumbai - 400 086<br><br>
                    
                    <strong>Contact Information:</strong><br>
                    📞 Phone: 9869331061 / 9967967977<br>
                    📧 Email: omprakashgajre124@gmail.com<br>
                    🌐 Website: www.dentistreedental.com<br><br>
                    
                    <strong>Office Hours (IST):</strong><br>
                    🌅 Morning: 9:00 AM - 2:00 PM IST<br>
                    🌆 Evening: 5:00 PM - 9:30 PM IST<br>
                    📅 Sunday: By Appointment Only
                </div>
            </div>

            <!-- Important Notes -->
            <div class="important-notes">
                <div class="notes-title">Important Instructions</div>
                <ul class="notes-list">
                    <li>Please arrive 10 minutes before your appointment time</li>
                    <li>Bring your prescription paper for every visit</li>
                    <li>If you need to reschedule, please call us at least 24 hours in advance</li>
                    <li>For urgent queries or changes, call us immediately</li>
                    <li>Please inform us about any allergies or medical conditions</li>
                </ul>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="doctor-signature">
                    <div class="doctor-name">Dr. Omprakash Gajre</div>
                    <div>BDS, MDS (Implantologist)</div>
                    <div>Chief Dental Surgeon</div>
                    <div style="margin-top: 10px; color: #666;">
                        We look forward to providing you with excellent dental care!<br>
                        See you at your appointment. 😊
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
