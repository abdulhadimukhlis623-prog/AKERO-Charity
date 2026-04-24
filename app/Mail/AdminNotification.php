<?php
// File: app/Mail/AdminNotification.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactMessage;

class AdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;

    public function __construct(ContactMessage $contact)
    {
        $this->contact = $contact;
    }

    public function build()
    {
        return $this->from(config('mail.from.address'), config('app.name'))
                    ->subject('New Contact Message: ' . $this->contact->subject)
                    ->view('emails.admin-notification')
                    ->with([
                        'contact' => $this->contact,
                        'adminUrl' => route('admin.messages.show', $this->contact->id)
                    ]);
    }
}