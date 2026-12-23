<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Request Received - Dentistree Dental Studio</title>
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
        .status-badge {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }
        .section-title {
            color: #1a5dc8;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .appointment-details {
            background: #eff6ff;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px solid #1a5dc8;
            box-shadow: 0 2px 10px rgba(26, 93, 200, 0.1);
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
            color: #1a5dc8;
            width: 120px;
            flex-shrink: 0;
        }
        .detail-value {
            color: #333;
            font-weight: 500;
        }
        .next-steps {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .steps-title {
            color: #059669;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .steps-title::before {
            content: "📋";
            margin-right: 8px;
        }
        .steps-list {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
            padding-left: 20px;
        }
        .steps-list li {
            margin-bottom: 8px;
        }
        .contact-info {
            background: #f0fdf4;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #10b981;
        }
        .contact-title {
            color: #10b981;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .contact-title::before {
            content: "📞";
            margin-right: 8px;
        }
        .contact-details {
            color: #666;
            font-size: 14px;
            line-height: 1.8;
        }
        .footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            text-align: center;
            border-top: 2px solid #1a5dc8;
        }
        .clinic-signature {
            color: #333;
            font-size: 14px;
            line-height: 1.8;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .clinic-name {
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
            <h1>📋 Appointment Request Received</h1>
            <p>Thank you for choosing Dentistree Dental Studio</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Status Badge -->
            <div class="status-badge">
                ⏳ Request Received — Not Yet Confirmed
            </div>

            <!-- Appointment Details -->
            <div class="section-title">Your Appointment Request</div>
            <div class="appointment-details">
                <div class="detail-row">
                    <div class="detail-label">👤 Name:</div>
                    <div class="detail-value">{{ $appointment->first_name }} {{ $appointment->last_name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">📧 Email:</div>
                    <div class="detail-value">{{ $appointment->email }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">📱 Phone:</div>
                    <div class="detail-value">{{ $appointment->phone }}</div>
                </div>
                @if($appointment->preferred_date)
                <div class="detail-row">
                    <div class="detail-label">📅 Preferred Date:</div>
                    <div class="detail-value">{{ \Carbon\Carbon::parse($appointment->preferred_date)->format('M j, Y') }}</div>
                </div>
                @endif
                @if($appointment->preferred_time_slot)
                <div class="detail-row">
                    <div class="detail-label">⏰ Preferred Time:</div>
                    <div class="detail-value">{{ $appointment->preferred_time_slot }}</div>
                </div>
                @endif
                @if($appointment->message)
                <div class="detail-row">
                    <div class="detail-label">💬 Message:</div>
                    <div class="detail-value">{{ $appointment->message }}</div>
                </div>
                @endif
                <div class="detail-row">
                    <div class="detail-label">📅 Submitted:</div>
                    <div class="detail-value">{{ $appointment->created_at->setTimezone('Asia/Kolkata')->format('M j, Y - g:i A') }} IST</div>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="section-title">What Happens Next?</div>
            <div class="next-steps">
                <div class="steps-title">Next Steps</div>
                <ul class="steps-list">
                    <li>Our dental team will review your appointment request</li>
                    <li>We will contact you shortly to confirm your appointment time</li>
                    <li>You will receive a confirmation email with all details</li>
                    <li>Please keep your phone available for our call</li>
                    <li>For urgent queries, feel free to call us directly</li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div class="section-title">Contact Information</div>
            <div class="contact-info">
                <div class="contact-title">Get in Touch</div>
                <div class="contact-details">
                    <strong>🦷 Dentistree Dental & Implant Studio</strong><br>
                    📍 Sandu Sanskar, Block No. 24, Beside Central Bank, Near Lenskart<br>
                    📍 Sarvodaya Signal, Ghatkopar (W), Mumbai - 400 086<br><br>
                    
                    <strong>📞 Phone:</strong> 9869331061 / 9967967977<br>
                    <strong>📧 Email:</strong> omprakashgajre124@gmail.com<br>
                    <strong>🌐 Website:</strong> www.dentistreedental.com<br><br>
                    
                    <strong>🕐 Office Hours (IST):</strong><br>
                    🌅 Morning: 9:00 AM - 2:00 PM IST<br>
                    🌆 Evening: 5:00 PM - 9:30 PM IST<br>
                    📅 Sunday: By Appointment Only
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="clinic-signature">
                    <div class="clinic-name">Dentistree Dental & Implant Studio</div>
                    <div>Your Trusted Dental Care Partner</div>
                    <div style="margin-top: 10px; color: #666;">
                        We look forward to serving you and providing excellent dental care!<br>
                        Thank you for choosing our clinic. 😊
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
