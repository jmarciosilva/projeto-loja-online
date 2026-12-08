<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Mail\ContactConfirmationMail;
use App\Mail\ContactMessageMail;
use App\Mail\ContactReplyMail;
use App\Models\ContactMessage;
use App\Models\ContactReply;
use App\Models\MailSetting;
use App\Models\Page;
use App\Models\User;
use App\Services\MailSettingsService;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;

class ContactMessagesAdminTest extends TestCase
{
    use RefreshDatabase;

    private const STORE = 'contato@uaunetshopping.com.br';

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
            'username' => self::STORE,
            'from_address' => 'nao-responda@uaunetshopping.com.br',
            'from_name' => 'UAU NetShopping',
        ]);
    }

    private function createMessage(array $overrides = []): ContactMessage
    {
        return ContactMessage::query()->create(array_merge([
            'name' => 'Maria Compradora',
            'email' => 'maria@example.com',
            'subject' => 'Dúvida sobre um livro',
            'message' => 'O livro usado ainda está disponível?',
        ], $overrides));
    }

    public function test_guests_cannot_access_contact_messages(): void
    {
        $message = $this->createMessage();

        $this->get('/admin/mensagens')->assertRedirect('/login');
        $this->get('/admin/mensagens/'.$message->id)->assertRedirect('/login');
        $this->post('/admin/mensagens/'.$message->id.'/resposta', ['body' => 'Resposta de teste.'])->assertRedirect('/login');
    }

    public function test_form_submission_is_stored_before_notifying_the_store(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), [
            'name' => 'Maria Compradora',
            'email' => 'maria@example.com',
            'subject' => 'Dúvida',
            'message' => 'Olá, tudo bem com este livro?',
        ])->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Maria Compradora',
            'email' => 'maria@example.com',
            'subject' => 'Dúvida',
            'read_at' => null,
        ]);
        Mail::assertSent(ContactMessageMail::class);
        Mail::assertSent(ContactConfirmationMail::class);
    }

    public function test_honeypot_submission_is_not_stored(): void
    {
        Mail::fake();
        $this->configureStore();

        $this->post(route('contact.store'), [
            'name' => 'Robô',
            'email' => 'robo@example.com',
            'message' => 'Mensagem automática de spam.',
            'website' => 'http://spam.example',
        ]);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_message_is_kept_even_when_the_store_notification_fails(): void
    {
        $this->configureStore();

        $calls = 0;
        $pending = Mockery::mock(PendingMail::class);
        $pending->shouldReceive('send')->andReturnUsing(function () use (&$calls): void {
            $calls++;
            throw new \RuntimeException('SMTP indisponível');
        });
        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('to')->andReturn($pending);
        Mail::swap($mailer);

        $this->post(route('contact.store'), [
            'name' => 'Maria Compradora',
            'email' => 'maria@example.com',
            'message' => 'Mensagem que precisa ficar guardada.',
        ])->assertSessionHas('status')->assertSessionMissing('error');

        $this->assertDatabaseHas('contact_messages', ['email' => 'maria@example.com']);
    }

    public function test_list_shows_messages_and_can_filter_unread(): void
    {
        $read = $this->createMessage(['name' => 'Já Lida', 'read_at' => now()]);
        $unread = $this->createMessage(['name' => 'Ainda Nova']);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/mensagens')
            ->assertOk()
            ->assertSee('Ainda Nova')
            ->assertSee('Já Lida');

        $this->actingAs($user)->get('/admin/mensagens?nao_lidas=1')
            ->assertOk()
            ->assertSee('Ainda Nova')
            ->assertDontSee('Já Lida');
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $message = $this->createMessage();

        $this->actingAs(User::factory()->create())->get('/admin/mensagens/'.$message->id)->assertOk();

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_reply_is_sent_from_the_store_mailbox_and_recorded_in_history(): void
    {
        Mail::fake();
        $this->configureStore();
        $message = $this->createMessage();
        $user = User::factory()->create(['name' => 'Equipe da Loja']);

        $this->actingAs($user)->post('/admin/mensagens/'.$message->id.'/resposta', [
            'body' => 'Sim, o livro ainda está disponível. Quer reservar?',
        ])->assertRedirect('/admin/mensagens/'.$message->id)->assertSessionHas('status');

        Mail::assertSent(ContactReplyMail::class, 1);
        /** @var ContactReplyMail $mail */
        $mail = Mail::sent(ContactReplyMail::class)->first();
        $this->assertTrue($mail->hasTo('maria@example.com'), 'destinatario');
        $this->assertSame(self::STORE, $mail->envelope()->from->address, 'remetente');
        $this->assertSame('Re: Dúvida sobre um livro', $mail->envelope()->subject, 'assunto');
        $this->assertTrue(
            collect($mail->envelope()->replyTo)->contains(fn ($address): bool => $address->address === self::STORE),
            'reply-to',
        );

        $reply = ContactReply::query()->firstOrFail();
        $this->assertSame($message->id, $reply->contact_message_id);
        $this->assertSame($user->id, $reply->user_id);
        $this->assertSame('maria@example.com', $reply->to_address);
        $this->assertNotNull($message->fresh()->replied_at);
    }

    public function test_reply_is_refused_without_mail_configuration(): void
    {
        Mail::fake();
        $message = $this->createMessage();

        $this->actingAs(User::factory()->create())
            ->post('/admin/mensagens/'.$message->id.'/resposta', ['body' => 'Resposta sem configuração.'])
            ->assertSessionHas('error');

        Mail::assertNothingSent();
        $this->assertDatabaseCount('contact_replies', 0);
    }

    public function test_failed_reply_is_not_recorded_in_history(): void
    {
        $this->configureStore();
        $message = $this->createMessage();

        $pending = Mockery::mock(PendingMail::class);
        $pending->shouldReceive('send')->andThrow(new \RuntimeException('SMTP recusou'));
        $mailer = Mockery::mock(Mailer::class);
        $mailer->shouldReceive('to')->andReturn($pending);
        Mail::swap($mailer);

        $this->actingAs(User::factory()->create())
            ->post('/admin/mensagens/'.$message->id.'/resposta', ['body' => 'Esta resposta falha no envio.'])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('contact_replies', 0);
        $this->assertNull($message->fresh()->replied_at);
    }

    public function test_store_mailbox_is_the_login_even_when_the_sender_is_an_alias(): void
    {
        $this->configureStore();

        // O remetente é o alias; a caixa da loja (onde chegam as mensagens) é o login.
        $this->assertSame(self::STORE, app(MailSettingsService::class)->storeAddress());
        $this->assertSame('nao-responda@uaunetshopping.com.br', MailSetting::query()->firstOrFail()->from_address);
    }

    public function test_reply_body_is_validated(): void
    {
        Mail::fake();
        $this->configureStore();
        $message = $this->createMessage();

        $this->actingAs(User::factory()->create())
            ->post('/admin/mensagens/'.$message->id.'/resposta', ['body' => 'curta'])
            ->assertSessionHasErrors('body');

        Mail::assertNothingSent();
    }
}
