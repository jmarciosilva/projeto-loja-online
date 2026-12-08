<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Models\MailSetting;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Page::query()->create([
            'title' => 'Contato',
            'slug' => 'contato',
            'content' => '## Texto antigo que não deve aparecer',
            'status' => PageStatus::Published,
            'meta_title' => 'Fale conosco · UAU NetShopping',
            'meta_description' => 'Tire dúvidas sobre produtos, entregas e trocas.',
        ]);
    }

    private function configureStore(): void
    {
        MailSetting::query()->create([
            'host' => 'smtp.hostinger.com',
            'port' => 465,
            'encryption' => 'ssl',
            'username' => 'contato@uaunetshopping.com.br',
            'from_address' => 'nao-responda@uaunetshopping.com.br',
            'from_name' => 'UAU NetShopping',
        ]);
    }

    public function test_contact_page_renders_the_new_layout_with_the_form(): void
    {
        $this->configureStore();

        $this->get('/paginas/contato')
            ->assertOk()
            ->assertSee('Fale conosco')
            ->assertSee('Estamos prontos para ajudar.')
            ->assertSee('Canais de atendimento', false)
            ->assertSee('id="formulario-contato"', false)
            ->assertSee(route('contact.store'), false)
            ->assertSee('<title>Fale conosco · UAU NetShopping', false)
            ->assertDontSee('Texto antigo que não deve aparecer');
    }

    public function test_store_email_is_shown_as_a_mailto_link_when_configured(): void
    {
        $this->configureStore();

        $this->get('/paginas/contato')
            ->assertOk()
            ->assertSee('href="mailto:contato@uaunetshopping.com.br"', false);
    }

    public function test_contact_page_without_configuration_shows_the_unavailable_notice(): void
    {
        $this->get('/paginas/contato')
            ->assertOk()
            ->assertSee('será divulgado em breve', false)
            ->assertSee('indisponível no momento', false)
            ->assertDontSee('mailto:', false);
    }
}
