<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Request</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);">
            <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" style="height: 50px;">
            <h2 style="color: white;">TechSate</h2>
        </div>
        <div style="padding: 30px;">
            <h3>Hello {{ $name }},</h3>
            <p>We received a request to reset your password for your TechSate account.</p>
            <p>Click the button below to reset your password:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $resetUrl }}" style="background: #0066FF; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                    Reset Password
                </a>
            </div>
            <p>Or copy and paste this link into your browser:</p>
            <p style="background: #f5f5f5; padding: 10px; word-break: break-all;">{{ $resetUrl }}</p>
            <p>This link will expire in 60 minutes.</p>
            <p>If you did not request a password reset, please ignore this email.</p>
            <hr>
            <p style="color: #666; font-size: 12px;">This is an automated message, please do not reply.</p>
            <p style="color: #666; font-size: 12px;">&copy; {{ date('Y') }} TechSate. All rights reserved.</p>
        </div>
    </div>
</body>
</html>