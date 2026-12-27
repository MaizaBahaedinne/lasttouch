<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Alerte envoyee a l'entreprise quand un visiteur demande un devis. */
class NewLead extends Mailable
{
    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('crm.mail.lead_subject', ['name' => $this->lead->name]));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.lead');
    }
}
