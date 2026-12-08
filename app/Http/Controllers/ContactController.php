<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactConfirmationMail;
use App\Mail\ContactMessageMail;
use App\Services\ContactMessageService;
use App\Services\MailSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Recebe a mensagem do formulário de contato e a envia à caixa da loja.
 *
 * A proteção contra abuso é em camadas: limite de envios por IP (rota), campo-isca
 * (honeypot) e validação dos tamanhos. Cada mensagem válida é registrada no admin
 * (Mensagens de contato) e avisada por e-mail ao endereço configurado em
 * Configurações > E-mail.
 */
class ContactController extends Controller
{
    /** Slug da página do CMS que exibe o formulário. */
    public const PAGE_SLUG = 'contato';

    public function store(ContactMessageRequest $request, MailSettingsService $mail, ContactMessageService $messages): RedirectResponse
    {
        $recipient = $mail->storeAddress();

        if ($recipient === null) {
            return back()
                ->withInput($request->except('website'))
                ->with('error', 'O formulário está indisponível no momento. Tente novamente mais tarde.');
        }

        // Robô preencheu o campo-isca: responde como se tivesse enviado, sem enviar.
        if (filled($request->input('website'))) {
            return $this->sent();
        }

        $data = $request->validated();
        $subjectLine = filled($data['subject'] ?? null) ? $data['subject'] : 'Nova mensagem';

        // Primeiro o registro: a mensagem fica no admin mesmo se o e-mail falhar.
        $messages->record([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
        ]);

        try {
            Mail::to($recipient)->send(new ContactMessageMail(
                senderName: $data['name'],
                senderEmail: $data['email'],
                subjectLine: $subjectLine,
                body: $data['message'],
            ));
        } catch (Throwable $exception) {
            // Sem o conteúdo da mensagem nem a senha no log; só o tipo da falha.
            // A mensagem já está registrada no admin, então o visitante não perde nada.
            Log::warning('Falha ao enviar aviso da mensagem de contato à loja.', ['exception' => $exception::class]);
        }

        try {
            Mail::to($data['email'])->send(new ContactConfirmationMail(
                senderName: $data['name'],
                subjectLine: $subjectLine,
                body: $data['message'],
            ));
        } catch (Throwable $exception) {
            Log::warning('Falha ao enviar confirmação do formulário de contato.', ['exception' => $exception::class]);
        }

        return $this->sent();
    }

    private function sent(): RedirectResponse
    {
        return redirect()
            ->to(route('pages.show', self::PAGE_SLUG).'#formulario-contato')
            ->with('status', 'Mensagem enviada! Enviamos uma confirmação para o seu e-mail e responderemos em breve.');
    }
}
