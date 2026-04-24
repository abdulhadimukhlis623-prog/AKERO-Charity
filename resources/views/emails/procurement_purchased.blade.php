<!DOCTYPE html>
<html>
<head>
    <title>Item Purchased Notification</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: auto; padding: 20px; }
        .header { background: #27ae60; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Item Purchased!</h2>
        </div>
        <div class="content">
            <p>Dear Supplier,</p>
            <p>The required item <strong>{{ $procurementItem->title }}</strong> has been successfully purchased.</p>
            
            <p><strong>Purchase Details:</strong></p>
            <ul>
                <li>Item: {{ $procurementItem->title }}</li>
                <li>Category: {{ $procurementItem->category }}</li>
                <li>Quantity Required: {{ $procurementItem->quantity_required }} {{ $procurementItem->unit }}</li>
                @if($procurementItem->purchase_notes)
                    <li>Notes: {{ $procurementItem->purchase_notes }}</li>
                @endif
            </ul>
            
            <p>Thank you for your proposal. We will announce new procurement opportunities in the future.</p>
            <p>Best regards,<br>Procurement Team</p>
        </div>
        <div class="footer">
            <p>This is an automated notification.</p>
        </div>
    </div>
</body>
</html>