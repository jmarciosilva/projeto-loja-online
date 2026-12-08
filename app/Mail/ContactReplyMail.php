<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Resposta da loja ao visitante. Sai da caixa de contato, e a resposta do
 * visitante volta para essa mesma caixa.
 */
class ContactReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $body,
        public readonly string $subjectLine,
        public readonly string $storeAddress,
        public readonly string $storeName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
            from: new Address($this->storeAddress, $this->storeName),
            replyTo: [new Address($this->storeAddress, $this->storeName)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-reply',
            text: 'emails.contact-reply-text',
        );
    }
}
