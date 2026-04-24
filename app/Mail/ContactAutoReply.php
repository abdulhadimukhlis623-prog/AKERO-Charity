<?php
// File: app/Mail/ContactAutoReply.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactMessage;

class ContactAutoReply extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;

    public function __construct(ContactMessage $contact)
    {
        $this->contact = $contact;
    }

    public function build()
    {
        $settings = \DB::table('site_settings')->first();
        
        return $this->from(config('mail.from.address'), config('app.name'))
                    ->subject('Thank you for contacting ' . config('app.name'))
                    ->view('emails.contact-auto-reply')
                    ->with([
                        'contact' => $this->contact,
                        'settings' => $settings,
                        'logo' => asset('assets/images/logo.png'),
                    ]);
    }
}