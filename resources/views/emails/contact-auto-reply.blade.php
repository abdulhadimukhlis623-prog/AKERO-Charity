{{-- File: resources/views/emails/contact-auto-reply.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Contacting Us</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
        .reference-box { background: #e7f3ff; border-left: 4px solid #0066cc; padding: 15px; margin: 20px 0; border-radius: 4px; }
        .reference-number { font-family: monospace; font-size: 18px; font-weight: bold; color: #0066cc; }
        .message-summary { background: #f9f9f9; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 24px; background: #0066cc; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        .social-links { margin-top: 15px; }
        .social-links a { color: #666; text-decoration: none; margin: 0 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 28px;">📬 Thank You!</h1>
            <p style="margin: 10px 0 0; opacity: 0.9;">We've received your message</p>
        </div>
        
        <div class="content">
            <p>Dear <strong>{{ $contact->name }}</strong>,</p>
            
            <p>Thank you for reaching out to {{ config('app.name') }}. We have successfully received your message and appreciate you taking the time to contact us.</p>
            
            <div class="reference-box">
                <strong>📋 Your Reference Number:</strong><br>
                <span class="reference-number">{{ $contact->reference_number }}</span>
                <p style="margin: 10px 0 0; font-size: 14px;">Please keep this reference number for future correspondence.</p>
            </div>
            
            <div class="message-summary">
                <strong>📝 Message Summary:</strong><br>
                <p style="margin: 10px 0;"><strong>Subject:</strong> {{ $contact->subject }}</p>
                <p style="margin: 10px 0;"><strong>Your Message:</strong><br>
                {{ Str::limit($contact->message, 200) }}</p>
            </div>
            
            <p><strong>⏱️ What happens next?</strong></p>
            <ul style="padding-left: 20px;">
                <li>Our support team will review your message within 24-48 hours</li>
                <li>You will receive a personalized response at this email address</li>
                <li>Priority support is available for urgent matters</li>
            </ul>
            
            <p>If you need immediate assistance, please contact us:</p>
            <p>
                📞 Phone: {{ $settings->phone ?? '+1 (555) 123-4567' }}<br>
                ✉️ Email: {{ $settings->email ?? config('mail.from.address') }}<br>
                🌐 Website: <a href="{{ url('/') }}">{{ config('app.url') }}</a>
            </p>
            
            <center>
                <a href="{{ url('/') }}" class="btn">Visit Our Website</a>
            </center>
        </div>
        
        <div class="footer">
            <p style="margin: 0;">{{ config('app.name') }} - Your Trusted Partner</p>
            <p style="margin: 10px 0 0;">{{ $settings->address ?? '123 Business Street, City, Country' }}</p>
            <div class="social-links">
                <a href="#">Facebook</a> •
                <a href="#">Twitter</a> •
                <a href="#">LinkedIn</a>
            </div>
            <p style="margin: 20px 0 0; font-size: 12px;">This is an automated message. Please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>