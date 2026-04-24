
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
        .reply-box { background: #f0f7ff; border-left: 4px solid #0066cc; padding: 20px; margin: 20px 0; border-radius: 4px; }
        .btn { display: inline-block; padding: 12px 24px; background: #11998e; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        .original-message { background: #f9f9f9; padding: 15px; border-radius: 4px; margin: 20px 0; border: 1px solid #e0e0e0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 28px;">💬 Response to Your Inquiry</h1>
            <p style="margin: 10px 0 0; opacity: 0.9;">Reference: {{ $contact->reference_number }}</p>
        </div>
        
        <div class="content">
            <p>Dear <strong>{{ $contact->name }}</strong>,</p>
            
            <p>Thank you for your patience. We have reviewed your inquiry and here is our response:</p>
            
            <div class="reply-box">
                <strong>📨 Our Response:</strong><br>
                <p style="margin-top: 10px;">{!! nl2br(e($replyMessage)) !!}</p>
            </div>
            
            <div class="original-message">
                <strong>📋 Your Original Message:</strong><br>
                <p style="margin: 10px 0;"><strong>Subject:</strong> {{ $contact->subject }}</p>
                <p style="margin: 10px 0;"><strong>Message:</strong><br>
                {{ Str::limit($contact->message, 300) }}</p>
            </div>
            
            <p>If you have any further questions, please don't hesitate to contact us:</p>
            <p>
                📧 Email: {{ config('mail.from.address') }}<br>
                📞 Phone: {{ $settings->phone ?? '+1 (555) 123-4567' }}
            </p>
            
            <center>
                <a href="{{ url('/') }}" class="btn">Visit Our Website</a>
            </center>
        </div>
        
        <div class="footer">
            <p style="margin: 0;">Thank you for choosing {{ config('app.name') }}</p>
            <p style="margin: 10px 0 0; font-size: 12px;">This is an automated response. For further assistance, please create a new inquiry.</p>
        </div>
    </div>
</body>
</html>