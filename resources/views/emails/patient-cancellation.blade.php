<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Cancelled - Dentistree Dental Studio</title>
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
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
        .cancellation-badge {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }
        .section-title {
            color: #ef4444;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .appointment-details {
            background: #fef2f2;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px solid #ef4444;
            box-shadow: 0 2px 10px rgba(239, 68, 68, 0.1);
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
            color: #dc2626;
            width: 120px;
            flex-shrink: 0;
        }
        .detail-value {
            color: #333;
            font-weight: 500;
        }
        .reschedule-info {
            background: #f0f9ff;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #1a5dc8;
        }
        .reschedule-title {
            color: #1a5dc8;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .reschedule-title::before {
            content: "📞";
            margin-right: 8px;
        }
        .contact-details {
            color: #666;
            font-size: 14px;
            line-height: 1.8;
        }
        .apology-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            text-align: center;
        }
        .apology-text {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            font-style: italic;
        }
        .footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            text-align: center;
            border-top: 2px solid #ef4444;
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
            <h1>❌ Appointment Cancelled</h1>
            <p>We regret to inform you about your appointment</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Cancellation Badge -->
            <div class="cancellation-badge">
                📅 Your Appointment has been CANCELLED
            </div>

            <!-- Appointment Details -->
            <div class="section-title">Cancelled Appointment Details</div>
            <div class="appointment-details">
                <div class="detail-row">
                    <div class="detail-label">👤 Patient:</div>
                    <div class="detail-value">{{ $appointment->first_name }} {{ $appointment->last_name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">✗ Status:</div>
                    <div class="detail-value" style="color: #ef4444; font-weight: 700;">CANCELLED</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">⏰ Original Time:</div>
                    <div class="detail-value">{{ $appointment->preferred_time_slot }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">📱 Phone:</div>
                    <div class="detail-value">{{ $appointment->phone }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">📧 Email:</div>
                    <div class="detail-value">{{ $appointment->email }}</div>
                </div>
            </div>

            <!-- Reschedule Information -->
            <div class="section-title">Need to Reschedule?</div>
            <div class="reschedule-info">
                <div class="reschedule-title">Contact Us Immediately</div>
                <div class="contact-details">
                    If you believe this was done in error or would like to reschedule your appointment, please contact us immediately:
                    
                    <div style="margin-top: 15px;">
                        <strong>📞 Phone:</strong> 9869331061 / 9967967977<br>
                        <strong>📧 Email:</strong> omprakashgajre124@gmail.com<br>
                        <strong>🌐 Website:</strong> www.dentistreedental.com
                    </div>
                    
                    <div style="margin-top: 15px; color: #666; font-size: 13px;">
                        <strong>Office Hours (IST):</strong><br>
                        🌅 Morning: 9:00 AM - 2:00 PM IST<br>
                        🌆 Evening: 5:00 PM - 9:30 PM IST<br>
                        📅 Sunday: By Appointment Only
                    </div>
                </div>
            </div>

            <!-- Apology Section -->
            <div class="apology-section">
                <div class="apology-text">
                    "We sincerely apologize for any inconvenience caused. 
                    Your dental health is important to us, and we hope to serve you soon. 
                    Please don't hesitate to reach out if you need any assistance."
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="doctor-signature">
                    <div class="doctor-name">Dr. Omprakash Gajre</div>
                    <div>BDS, MDS (Implantologist)</div>
                    <div>Chief Dental Surgeon</div>
                    <div style="margin-top: 10px; color: #666;">
                        Dentistree Dental & Implant Studio<br>
                        Ghatkopar, Mumbai
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
