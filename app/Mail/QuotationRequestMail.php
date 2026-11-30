<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuotationRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;
    public string $sourceType;

    public function __construct(array $payload, string $sourceType = 'Quotation Request')
    {
        $this->payload = $payload;
        $this->sourceType = $sourceType;
    }

    public function envelope(): Envelope
    {
        $senderName = $this->payload['name'] ?? 'Website Visitor';
        $senderEmail = $this->payload['email'] ?? null;

        return new Envelope(
            subject: "[CodeBrain] {$this->sourceType} from {$senderName}",
            replyTo: $senderEmail ? [new Address($senderEmail, $senderName)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.quotation',
        );
    }
}

