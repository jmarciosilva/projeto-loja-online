<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Confirmação enviada a quem preencheu o formulário de contato, com uma cópia
 * da mensagem recebida pela loja.
 */
class ContactConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $senderName,
        public readonly string $subjectLine,
        public readonly string $body,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Recebemos sua mensagem · '.config('mail.from.name'));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-confirmation',
            text: 'emails.contact-confirmation-text',
        );
    }
}
