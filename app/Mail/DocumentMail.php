<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\Quote;
use App\Support\Pdf;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Devis ou facture en piece jointe, dans la langue du client. */
class DocumentMail extends Mailable
{
    public string $kind;

    public function __construct(public Quote|Invoice $document)
    {
        $this->kind = $document instanceof Quote ? 'quote' : 'invoice';
        $this->locale($document->client->locale);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address(config('company.email'), config('company.name'))],
            subject: __("document.mail.{$this->kind}_subject", ['number' => $this->document->number]).' - '.config('company.name'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.document');
    }

    public function attachments(): array
    {
        return [Attachment::fromData(fn () => Pdf::make($this->document), Pdf::name($this->document))->withMime('application/pdf')];
    }
}
