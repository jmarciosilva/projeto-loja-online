<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Mail\ContactConfirmationMail;
use App\Mail\ContactMessageMail;
use App\Models\MailSetting;
use App\Models\Page;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private const STORE_ADDRESS = 'contato@uaunetshopping.com.br';

    protected function setUp(): void
    {
        parent::setUp();

        Page::query()->create([
            'title' => 'Contato',
            'slug' => 'contato',
            'content' => '## Fale com a gente',
            'status' => PageStatus::Published,
        ]);
    }

    private function configureStore(): void
    {
        MailSetting::query()->create([
            'host' => 'smtp.hostinger.com',
            'port' => 465,
            'encryption' => 'ssl',
            'username' => self::STORE_ADDRESS,
            'from_address' => self::STORE_ADDRESS,
            'from_name' => 'UAU NetShopping',
        ]);
    }

    /** @return array<string, string> */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Maria Compradora',
            'email' => 'maria@example.com',
            'subject' => 'Dúvida sobre um livro',
            'message' => 'Olá, o livro usado ainda está disponível?',
        ], $overrides);
    }

    public function test_contact_page_shows_the_form_when_mail_is_configured(): void
    {
        $this->configureStore();

        $this->get('/paginas/contato')
            ->assertOk()
            ->assertSee('id="formulario-contato"', false)
            ->assertSee(route('contact.store'), false);
    }

    public function test_contact_form_is_unavailable_without_mail_configuration(): void
    {
        $this->get('/paginas/contato')
            ->assertOk()
            ->assertSee('indisponível no momento', false)
            ->assertDontSee(route('contact.store'), false);
    }

    public function test_message_is_sent_to_the_store_with_the_visitor_as_reply_to(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), $this->validPayload())
            ->assertRedirect('/paginas/contato#formulario-contato')
            ->assertSessionHas('status');

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail): bool {
            return $mail->hasTo(self::STORE_ADDRESS)
                && collect($mail->envelope()->replyTo)->contains(
                    fn ($address): bool => $address->address === 'maria@example.com' && $address->name === 'Maria Compradora',
                )
                && str_contains($mail->envelope()->subject, 'Dúvida sobre um livro');
        });
        Mail::assertSentCount(2);
    }

    public function test_visitor_receives_a_confirmation_with_a_copy_of_the_message(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), $this->validPayload());

        Mail::assertSent(ContactConfirmationMail::class, function (ContactConfirmationMail $mail): bool {
            return $mail->hasTo('maria@example.com')
                && $mail->body === 'Olá, o livro usado ainda está disponível?';
        });
    }

    public function test_failed_confirmation_does_not_turn_a_delivered_message_into_an_error(): void
    {
        $this->configureStore();

        // Primeiro envio (loja) passa; o segundo (confirmação) falha.
        $calls = 0;
        $mailer = Mockery::mock(Mailer::class);
        $pending = Mockery::mock(PendingMail::class);
        $pending->shouldReceive('send')->andReturnUsing(function () use (&$calls): void {
            $calls++;
            if ($calls === 2) {
                throw new \RuntimeException('SMTP indisponível');
            }
        });
        $mailer->shouldReceive('to')->andReturn($pending);
        Mail::swap($mailer);

        $this->post(route('contact.store'), $this->validPayload())
            ->assertRedirect('/paginas/contato#formulario-contato')
            ->assertSessionHas('status')
            ->assertSessionMissing('error');

        $this->assertSame(2, $calls);
    }

    public function test_missing_subject_uses_a_default_title(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), $this->validPayload(['subject' => '']));

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail): bool {
            return str_contains($mail->envelope()->subject, 'Nova mensagem');
        });
    }

    public function test_invalid_input_is_rejected_without_sending(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), $this->validPayload([
            'email' => 'nao-e-email',
            'message' => 'curta',
        ]))->assertSessionHasErrors(['email', 'message']);

        Mail::assertNothingSent();
    }

    public function test_subject_with_line_breaks_is_rejected(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), $this->validPayload([
            'subject' => "Oi\r\nBcc: alguem@example.com",
        ]))->assertSessionHasErrors('subject');

        Mail::assertNothingSent();
    }

    public function test_honeypot_filled_pretends_success_without_sending(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), $this->validPayload(['website' => 'http://spam.example']))
            ->assertRedirect('/paginas/contato#formulario-contato')
            ->assertSessionHas('status');

        Mail::assertNothingSent();
    }

    public function test_submission_is_refused_when_mail_is_not_configured(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->validPayload())
            ->assertSessionHas('error');

        Mail::assertNothingSent();
    }

    public function test_too_many_submissions_from_one_visitor_are_throttled(): void
    {
        Mail::fake();
        $this->configureStore();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('contact.store'), $this->validPayload());
        }

        $this->post(route('contact.store'), $this->validPayload())->assertStatus(429);
        // Cada envio gera duas mensagens: uma para a loja e a confirmação ao cliente.
        Mail::assertSentCount(10);
    }

    public function test_html_emails_show_the_sender_name_and_escape_visitor_content(): void
    {
        $mail = new ContactMessageMail(
            senderName: '<b>Maria</b>',
            senderEmail: 'maria@example.com',
            subjectLine: 'Oi',
            body: "Linha 1\n<script>alert(1)</script>",
        );

        $html = $mail->render();

        $this->assertStringContainsString('&lt;b&gt;Maria&lt;/b&gt;', $html);
        $this->assertStringContainsString('Linha 1', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
    }
}
