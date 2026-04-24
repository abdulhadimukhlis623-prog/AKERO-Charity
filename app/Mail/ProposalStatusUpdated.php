<?php

namespace App\Mail;

use App\Models\ProcurementProposal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProposalStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;
    
    public $proposal;
    public $statusMessage;
    
    public function __construct(ProcurementProposal $proposal, $statusMessage)
    {
        $this->proposal = $proposal;
        $this->statusMessage = $statusMessage;
    }
    
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Proposal Status Update - ' . $this->proposal->procurementItem->title,
        );
    }
    
    public function content(): Content
    {
        return new Content(
            view: 'emails.proposal_status',
        );
    }
}