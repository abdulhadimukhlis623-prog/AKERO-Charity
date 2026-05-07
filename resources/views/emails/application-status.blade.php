{{-- File: resources/views/emails/application-status.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status Update</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #28a745 0%, #218838 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
        .status-box { background: #e9f7ef; border-left: 4px solid #28a745; padding: 15px; margin: 20px 0; border-radius: 4px; }
        .details { background: #f9f9f9; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 24px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1 style="margin: 0;">Application Update</h1>
        <p style="margin: 10px 0 0;">Your job application status has been updated</p>
    </div>

    <div class="content">
        <p>Dear <strong>{{ $application->full_name }}</strong>,</p>

        <div class="status-box">
            {{ $statusMessage }}
        </div>

        <div class="details">
            <p><strong>Position:</strong> {{ $application->job->title }}</p>
            <p><strong>Application Date:</strong> {{ $application->created_at->format('F d, Y') }}</p>
            <p><strong>Current Status:</strong> {{ ucfirst($application->status) }}</p>
        </div>

        @if($application->admin_notes)
        <div class="details">
            <strong> Additional Notes from HR:</strong>
            <p style="margin-top: 10px;">{{ $application->admin_notes }}</p>
        </div>
        @endif

        @if($application->status == 'accepted')
            <p>We will contact you shortly with further instructions regarding the onboarding process.</p>
        @elseif($application->status == 'rejected')
            <p>We appreciate your interest in our organization and encourage you to apply for future positions.</p>
        @elseif($application->status == 'shortlisted')
            <p> Our recruitment team will contact you within 3–5 business days to schedule an interview.</p>
        @endif

        <center>
            <a href="{{ route('jobs.show', $application->job->slug) }}" class="btn">
                View Job Details
            </a>
        </center>
    </div>

    <div class="footer">
        <p style="margin: 0;">{{ config('app.name') }} HR Team</p>
        <p style="margin: 10px 0 0;">This is an automated email. Please do not reply directly.</p>
    </div>
</div>

</body>
</html>