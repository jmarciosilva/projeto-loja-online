<?php

namespace Tests\Feature;

use App\Mail\MailSettingsTestMail;
use App\Models\MailSetting;
use App\Models\User;
use App\Services\MailSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminMailSettingsTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'host' => 'smtp.uaunetshopping.com.br',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'contato@uaunetshopping.com.br',
            'password' => 'segredo-smtp-123',
            'from_address' => 'contato@uaunetshopping.com.br',
            'from_name' => 'UAU NetShopping',
        ], $overrides);
    }

    public function test_guests_cannot_access_mail_settings(): void
    {
        $this->get('/admin/configuracoes/email')->assertRedirect('/login');
        $this->put('/admin/configuracoes/email', $this->validPayload())->assertRedirect('/login');
        $this->post('/admin/configuracoes/email/teste', ['recipient' => 'a@b.com'])->assertRedirect('/login');
    }

    public function test_saving_stores_settings_and_encrypts_the_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload())
            ->assertRedirect('/admin/configuracoes/email');

        $settings = MailSetting::query()->firstOrFail();
        $this->assertSame('smtp.uaunetshopping.com.br', $settings->host);
        $this->assertSame(587, $settings->port);
        $this->assertSame('segredo-smtp-123', $settings->password);

        $raw = DB::table('mail_settings')->value('password');
        $this->assertNotSame('segredo-smtp-123', $raw);
        $this->assertStringNotContainsString('segredo-smtp-123', (string) $raw);
    }

    public function test_blank_password_keeps_the_saved_one(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload());

        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload(['password' => '']));

        $this->assertSame('segredo-smtp-123', MailSetting::query()->firstOrFail()->password);
    }

    public function test_password_is_never_rendered_back_into_the_form(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload());

        $this->actingAs($user)->get('/admin/configuracoes/email')
            ->assertOk()
            ->assertDontSee('segredo-smtp-123')
            ->assertSee('smtp.uaunetshopping.com.br');
    }

    public function test_invalid_settings_are_rejected_without_saving(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload([
            'port' => 70000,
            'from_address' => 'nao-e-email',
            'encryption' => 'md5',
        ]))->assertSessionHasErrors(['port', 'from_address', 'encryption']);

        $this->assertDatabaseCount('mail_settings', 0);
    }

    public function test_saved_settings_replace_the_env_values_for_every_send(): void
    {
        config(['mail.default' => 'log', 'mail.from.address' => 'env@example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload(['encryption' => 'ssl', 'port' => 465]));

        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.uaunetshopping.com.br', config('mail.mailers.smtp.host'));
        $this->assertSame(465, config('mail.mailers.smtp.port'));
        $this->assertSame('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertSame('segredo-smtp-123', config('mail.mailers.smtp.password'));
        $this->assertSame('contato@uaunetshopping.com.br', config('mail.from.address'));
        $this->assertSame('UAU NetShopping', config('mail.from.name'));
    }

    public function test_tls_uses_starttls_scheme(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload(['encryption' => 'tls']));

        $this->assertSame('smtp', config('mail.mailers.smtp.scheme'));
    }

    public function test_test_email_requires_saved_configuration(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/configuracoes/email/teste', ['recipient' => 'destino@example.com'])
            ->assertSessionHas('error');

        Mail::assertNothingSent();
    }

    public function test_test_email_is_sent_with_the_saved_configuration(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload());

        $this->actingAs($user)->post('/admin/configuracoes/email/teste', ['recipient' => 'destino@example.com'])
            ->assertSessionHas('status');

        // O remetente vem de `config('mail.from')` no momento do envio, por isso é
        // conferido aqui; `hasFrom()` só enxerga o remetente depois de montado.
        Mail::assertSent(MailSettingsTestMail::class, function (MailSettingsTestMail $mail): bool {
            return $mail->hasTo('destino@example.com')
                && config('mail.from.address') === 'contato@uaunetshopping.com.br';
        });
    }

    public function test_service_reports_configured_only_with_host_port_and_sender(): void
    {
        $service = app(MailSettingsService::class);
        $this->assertFalse($service->isConfigured());

        $user = User::factory()->create();
        $this->actingAs($user)->put('/admin/configuracoes/email', $this->validPayload());

        $this->assertTrue($service->isConfigured());
    }
}
