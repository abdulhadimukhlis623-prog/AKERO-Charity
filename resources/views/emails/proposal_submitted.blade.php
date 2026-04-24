<!DOCTYPE html>
<html>
<head>
    <title>Proposal Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: auto; padding: 20px; }
        .header { background: #3498db; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Proposal Confirmation</h2>
        </div>
        <div class="content">
            <p>Dear {{ $proposal->company_name }},</p>
            <p>Thank you for submitting your proposal for <strong>{{ $proposal->procurementItem->title }}</strong>.</p>
            
            <p><strong>Your Proposal Summary:</strong></p>
            <ul>
                <li>Product: {{ $proposal->product_name }}</li>
                <li>Quantity: {{ $proposal->quantity_offered }}</li>
                <li>Unit Price: ${{ number_format($proposal->unit_price, 2) }}</li>
                <li>Total Price: ${{ number_format($proposal->total_price, 2) }}</li>
                <li>Delivery Time: {{ $proposal->delivery_time }}</li>
            </ul>
            
            <p>We will review your proposal and contact you within 5-7 business days.</p>
            <p>You can check the status of your proposal through your email.</p>
            <p>Thank you for your interest.</p>
        </div>
        <div class="footer">
            <p>Proposal Reference: #{{ $proposal->id }}</p>
        </div>
    </div>
</body>
</html>