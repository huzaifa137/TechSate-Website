<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Message - TechSate</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #0066FF, #0052CC);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 0 0 10px 10px;
            border: 1px solid #e0e0e0;
            border-top: none;
        }
        .message-box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #0066FF;
        }
        .info-row {
            margin-bottom: 15px;
            padding: 10px;
            background: white;
            border-radius: 5px;
        }
        .label {
            font-weight: bold;
            color: #0066FF;
            width: 100px;
            display: inline-block;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #0066FF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📧 New Contact Form Message</h2>
            <p>Someone has submitted a contact form on TechSate website</p>
        </div>
        <div class="content">
            <div class="info-row">
                <span class="label">From:</span>
                <strong>{{ $messageData->name }}</strong> ({{ $messageData->email }})
            </div>
            <div class="info-row">
                <span class="label">Subject:</span>
                {{ $messageData->subject }}
            </div>
            <div class="info-row">
                <span class="label">Date:</span>
                {{ $messageData->created_at->format('F d, Y h:i A') }}
            </div>
            <div class="info-row">
                <span class="label">IP Address:</span>
                {{ $messageData->ip_address ?? 'N/A' }}
            </div>
            
            <div class="message-box">
                <strong>Message:</strong>
                <p style="margin-top: 10px;">{{ nl2br(e($messageData->message)) }}</p>
            </div>
            
            <a href="{{ url('/admin/messages/' . $messageData->id) }}" class="btn">
                📋 View in Admin Panel
            </a>
        </div>
        <div class="footer">
            <p>TechSate Technologies - Smart Solutions, Smarter Future</p>
            <p>Sky City Building @Rooftop, Bwaise, Kampala, Uganda</p>
            <p>This is an automated notification. Please log in to the admin panel to reply.</p>
        </div>
    </div>
</body>
</html>