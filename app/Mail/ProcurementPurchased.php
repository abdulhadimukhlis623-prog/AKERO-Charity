<?php

namespace App\Mail;

use App\Models\ProcurementItem;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProcurementPurchased extends Mailable
{
    use Queueable, SerializesModels;
    
    public $procurementItem;
    
    public function __construct(ProcurementItem $procurementItem)
    {
        $this->procurementItem = $procurementItem;
    }
    
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Item Purchased - ' . $this->procurementItem->title,
        );
    }
    
    public function content(): Content
    {
        return new Content(
            view: 'emails.procurement_purchased',
        );
    }
}