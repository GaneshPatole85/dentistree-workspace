<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General Inquiry - Dentistree Dental Studio</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #007bff;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .subject-badge {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .inquiry-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .detail-row {
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 100px;
        }
        .message-content {
            background-color: #ffffff;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            white-space: pre-wrap;
            margin-bottom: 30px;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
        .contact-info {
            margin-top: 20px;
            text-align: center;
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo"> Dentistree Dental & Implant Studio</div>
            <h2>New General Inquiry</h2>
        </div>
        
        <div class="subject-badge">
            {{ ucfirst($data['subject']) }}
        </div>
        
        <div class="inquiry-details">
            <div class="detail-row">
                <span class="detail-label">From:</span>
                <span>{{ $data['name'] }}</span>
            </div>
            
            @if($data['email'])
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span>{{ $data['email'] }}</span>
            </div>
            @endif
            
            <div class="detail-row">
                <span class="detail-label">Phone:</span>
                <span>{{ $data['phone'] }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span>{{ now()->setTimezone('Asia/Kolkata')->format('l, F j, Y \a\t g:i A') }} IST</span>
            </div>
        </div>
        
        <h3>Message:</h3>
        <div class="message-content">
            {{ $data['message'] }}
        </div>
        
        <div class="contact-info">
            <strong> Quick Contact:</strong><br>
            Call: <a href="tel:9869331061">9869331061</a> / <a href="tel:9967967977">9967967977</a><br>
            Email: <a href="mailto:omprakashgajre124@gmail.com">omprakashgajre124@gmail.com</a>
        </div>
        
        <div class="footer">
            <p>This inquiry was submitted via the contact form on Dentistree Dental Studio website.</p>
            <p>Please respond to the patient as soon as possible.</p>
        </div>
    </div>
</body>
</html>
