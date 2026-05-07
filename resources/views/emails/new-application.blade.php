{{-- File: resources/views/emails/new-application.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Job Application</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
        .details { background: #f9f9f9; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        .label { font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1 style="margin: 0;">📥 New Application</h1>
        <p style="margin: 10px 0 0;">A new job application has been received</p>
    </div>

    <div class="content">
        <p>
            A new application has been submitted for the position of 
            <strong>{{ $application->job->title }}</strong>.
        </p>

        <div class="details">
            <p><span class="label">👤 Name:</span> {{ $application->full_name }}</p>
            <p><span class="label">📧 Email:</span> {{ $application->email }}</p>
            <p><span class="label">📱 Phone:</span> {{ $application->phone }}</p>
            <p><span class="label">💼 Experience:</span> {{ $application->experience_years }} years</p>
            <p><span class="label">🏢 Current Company:</span> {{ $application->current_company ?? 'N/A' }}</p>
        </div>

        <p>Please review the application and update the status accordingly.</p>

        <center>
            <a href="{{ route('admin.applications.show', $application) }}" class="btn">
                Review Application
            </a>
        </center>
    </div>

    <div class="footer">
        <p style="margin: 0;">{{ config('app.name') }} System</p>
        <p style="margin: 10px 0 0;">This is an automated notification email.</p>
    </div>
</div>

</body>
</html>