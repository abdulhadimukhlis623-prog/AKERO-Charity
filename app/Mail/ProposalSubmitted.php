<?php

namespace App\Mail;

use App\Models\ProcurementProposal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProposalSubmitted extends Mailable
{
    use Queueable, SerializesModels;
    
    public $proposal;
    
    public function __construct(ProcurementProposal $proposal)
    {
        $this->proposal = $proposal;
    }
    
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Proposal Submitted - ' . $this->proposal->procurementItem->title,
        );
    }
    
    public function content(): Content
    {
        return new Content(
            view: 'emails.proposal_submitted',
        );
    }
}