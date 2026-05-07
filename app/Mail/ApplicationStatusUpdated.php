<?php
// app/Mail/ApplicationStatusUpdated.php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $statusMessage;

    public function __construct(JobApplication $application)
    {
        $this->application = $application;
        
        $statusMessages = [
            'pending' => 'Your application is pending review.',
            'reviewed' => 'Your application has been reviewed.',
            'shortlisted' => 'Congratulations! You have been shortlisted for the position.',
            'accepted' => 'We are pleased to inform you that you have been selected for the position.',
            'rejected' => 'Thank you for your interest, but we have decided to move forward with other candidates.'
        ];
        
        $this->statusMessage = $statusMessages[$application->status];
    }

    public function build()
    {
        return $this->subject('Application Status Update - ' . $this->application->job->title)
                    ->markdown('emails.application-status');
    }
}