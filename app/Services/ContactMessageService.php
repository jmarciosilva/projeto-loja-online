<?php

namespace App\Services;

use App\Mail\ContactReplyMail;
use App\Models\ContactMessage;
use App\Models\ContactReply;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

/**
 * Regras das mensagens de contato: registrar, marcar como lida e responder.
 *
 * A resposta é enviada antes de ser registrada. Se o envio falhar, nada é gravado
 * no histórico, e o administrador vê o erro na tela, sem falsa sensação de envio.
 */
class ContactMessageService
{
    public function __construct(private readonly MailSettingsService $mail) {}

    /**
     * @param  array{name: string, email: string, subject: ?string, message: string}  $data
     */
    public function record(array $data): ContactMessage
    {
        return ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => filled($data['subject'] ?? null) ? $data['subject'] : null,
            'message' => $data['message'],
        ]);
    }

    public function markRead(ContactMessage $message): void
    {
        if (! $message->isRead()) {
            $message->forceFill(['read_at' => now()])->save();
        }
    }

    /**
     * Envia a resposta ao visitante, com "Responder para" apontando para a caixa
     * da loja, e registra o envio no histórico da mensagem.
     *
     * @throws RuntimeException quando a configuração de e-mail não existe.
     * @throws Throwable quando o servidor SMTP recusa o envio.
     */
    public function reply(ContactMessage $message, string $body, ?User $author): ContactReply
    {
        $storeAddress = $this->mail->storeAddress();

        if ($storeAddress === null) {
            throw new RuntimeException('Configure o e-mail da loja em Configurações > E-mail antes de responder.');
        }

        $subject = 'Re: '.($message->subject ?: 'sua mensagem à UAU NetShopping');

        $this->mail->applyToConfig();

        Mail::to($message->email)->send(new ContactReplyMail(
            body: $body,
            subjectLine: $subject,
            storeAddress: $storeAddress,
            storeName: (string) config('mail.from.name'),
        ));

        return DB::transaction(function () use ($message, $body, $author, $subject, $storeAddress): ContactReply {
            $reply = $message->replies()->make([
                'user_id' => $author?->id,
                'to_address' => $message->email,
                'subject' => $subject,
                'body' => $body,
            ]);
            $reply->save();

            $message->forceFill([
                'replied_at' => now(),
                'read_at' => $message->read_at ?? now(),
            ])->save();

            Log::info('Resposta de contato enviada.', [
                'contact_message_id' => $message->id,
                'from' => $storeAddress,
            ]);

            return $reply;
        });
    }
}
