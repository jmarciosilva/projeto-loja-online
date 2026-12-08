<?php

namespace App\Services;

use App\Mail\MailSettingsTestMail;
use App\Models\MailSetting;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

/**
 * Configuração SMTP administrada pela loja.
 *
 * Quando a loja tem configuração salva, `applyToConfig()` substitui o mailer
 * padrão e o remetente pelos valores do banco, para que todo envio da aplicação
 * use essas configurações. Sem configuração salva, valem os valores do `.env`.
 */
class MailSettingsService
{
    /** Criptografias aceitas e o esquema SMTP correspondente. */
    public const ENCRYPTIONS = ['none', 'tls', 'ssl'];

    public function __construct(private readonly Application $app) {}

    /**
     * Linha atual, ou uma instância vazia quando nada foi salvo.
     */
    public function current(): MailSetting
    {
        return MailSetting::query()->first() ?? new MailSetting;
    }

    /**
     * Uma configuração é utilizável quando tem servidor, porta e remetente.
     */
    public function isConfigured(?MailSetting $settings = null): bool
    {
        $settings ??= $this->current();

        return filled($settings->host)
            && filled($settings->port)
            && filled($settings->from_address);
    }

    /**
     * Caixa da loja: recebe as mensagens do formulário de contato e é de onde saem
     * as respostas. É o usuário de login da conta SMTP, que é a caixa real. O
     * remetente pode ser um alias (como `nao-responda@`), que encaminha para ela.
     * Nulo quando a configuração ainda não foi salva: o formulário fica indisponível
     * em vez de enviar para um endereço padrão.
     */
    public function storeAddress(): ?string
    {
        $settings = $this->current();

        if (! $this->isConfigured($settings)) {
            return null;
        }

        return filled($settings->username) ? $settings->username : $settings->from_address;
    }

    /**
     * Salva a configuração. Senha em branco mantém a senha já guardada.
     *
     * @param  array<string, mixed>  $data
     */
    public function save(array $data): MailSetting
    {
        $settings = $this->current();

        $attributes = [
            'host' => trim((string) $data['host']),
            'port' => (int) $data['port'],
            'encryption' => $data['encryption'],
            'username' => filled($data['username'] ?? null) ? trim((string) $data['username']) : null,
            'from_address' => trim((string) $data['from_address']),
            'from_name' => trim((string) $data['from_name']),
        ];

        if (filled($data['password'] ?? null)) {
            $attributes['password'] = (string) $data['password'];
        }

        $settings->fill($attributes);
        $settings->save();

        $this->applyToConfig();

        return $settings;
    }

    /**
     * Copia a configuração salva para `config('mail')` e descarta o mailer já
     * resolvido, para que o próximo envio use o transporte novo.
     */
    public function applyToConfig(): void
    {
        $settings = $this->current();

        if (! $this->isConfigured($settings)) {
            return;
        }

        $encryption = $settings->encryption ?? 'none';

        $this->app['config']->set([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            // `ssl` usa TLS implícito (porta 465). `tls` e `none` usam o SMTP comum,
            // que negocia STARTTLS quando o servidor oferece.
            'mail.mailers.smtp.scheme' => $encryption === 'ssl' ? 'smtps' : 'smtp',
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.host' => $settings->host,
            'mail.mailers.smtp.port' => $settings->port,
            'mail.mailers.smtp.username' => $settings->username,
            'mail.mailers.smtp.password' => $settings->password,
            'mail.from.address' => $settings->from_address,
            'mail.from.name' => $settings->from_name ?: config('app.name'),
        ]);

        $this->app->make('mail.manager')->purge('smtp');
    }

    /**
     * Envia um e-mail de teste com a configuração salva.
     *
     * @throws RuntimeException quando não há configuração salva.
     */
    public function sendTest(string $recipient): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Salve a configuração de e-mail antes de enviar um teste.');
        }

        $this->applyToConfig();

        Mail::to($recipient)->send(new MailSettingsTestMail);
    }
}
