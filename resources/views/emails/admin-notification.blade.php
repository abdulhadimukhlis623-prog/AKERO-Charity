{{-- File: resources/views/emails/admin-notification.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border: 1px solid #ddd; border-radius: 5px; }
        .header { background: #f44336; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .info-box { background: #f5f5f5; padding: 15px; border-left: 4px solid #f44336; margin: 20px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #f44336; color: white; text-decoration: none; border-radius: 4px; }
        .footer { background: #f8f9fa; padding: 15px; text-align: center; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0;">🔔 New Contact Message</h2>
        </div>
        
        <div class="content">
            <p>A new message has been submitted through the contact form.</p>
            
            <div class="info-box">
                <strong>Reference:</strong> {{ $contact->reference_number }}<br>
                <strong>From:</strong> {{ $contact->name }} ({{ $contact->email }})<br>
                <strong>Subject:</strong> {{ $contact->subject }}<br>
                <strong>Date:</strong> {{ $contact->created_at->format('F j, Y g:i A') }}<br>
                <strong>IP Address:</strong> {{ $contact->ip_address }}
            </div>
            
            <h3>Message:</h3>
            <p style="background: #f9f9f9; padding: 15px; border-radius: 4px;">{{ $contact->message }}</p>
            
            <center>
                <a href="{{ $adminUrl }}" class="btn">View & Reply in Admin Panel</a>
            </center>
        </div>
        
        <div class="footer">
            <p>This is an automated notification from {{ config('app.name') }} Contact System.</p>
        </div>
    </div>
</body>
</html>