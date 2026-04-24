<!DOCTYPE html>
<html>
<head>
    <title>Proposal Status Update</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .status { padding: 10px; margin: 20px 0; border-radius: 5px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Proposal Status Update</h2>
        </div>
        <div class="content">
            <p>Dear {{ $proposal->company_name }},</p>
            <p>Thank you for submitting your proposal for <strong>{{ $proposal->procurementItem->title }}</strong>.</p>
            
            <div class="status">
                <strong>Status:</strong> {{ ucfirst($proposal->status) }}
            </div>
            
            <p>{{ $statusMessage }}</p>
            
            @if($proposal->admin_notes)
                <p><strong>Admin Notes:</strong></p>
                <p>{{ $proposal->admin_notes }}</p>
            @endif
            
            <p><strong>Proposal Details:</strong></p>
            <ul>
                <li>Product: {{ $proposal->product_name }}</li>
                <li>Quantity: {{ $proposal->quantity_offered }}</li>
                <li>Total Price: ${{ number_format($proposal->total_price, 2) }}</li>
                <li>Delivery Time: {{ $proposal->delivery_time }}</li>
            </ul>
            
            <p>If you have any questions, please contact our procurement team.</p>
            <p>Thank you for your interest in working with us.</p>
        </div>
        <div class="footer">
            <p>This is an automated message. Please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>