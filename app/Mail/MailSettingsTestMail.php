<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** E-mail enviado pela tela de configuração para validar o SMTP. */
class MailSettingsTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Teste de configuração de e-mail · '.config('app.name'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.mail-settings-test');
    }
}
