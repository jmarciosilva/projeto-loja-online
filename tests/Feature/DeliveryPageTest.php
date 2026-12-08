<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeliveryPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Page::query()->create([
            'title' => 'Entrega e devoluções',
            'slug' => 'entrega-e-devolucoes',
            'content' => '## Texto antigo que não deve aparecer',
            'status' => PageStatus::Published,
            'meta_title' => 'Entrega e devoluções · UAU NetShopping',
            'meta_description' => 'Veja como funciona a entrega e as devoluções.',
        ]);
    }

    public function test_delivery_page_renders_the_new_layout(): void
    {
        $this->get('/paginas/entrega-e-devolucoes')
            ->assertOk()
            ->assertSee('Da vitrine até a sua porta.')
            ->assertSee('Como funciona a entrega')
            ->assertSee('Trocas e devoluções')
            ->assertSee('Perguntas frequentes')
            ->assertSee('<title>Entrega e devoluções · UAU NetShopping', false)
            ->assertDontSee('Texto antigo que não deve aparecer');
    }

    public function test_delivery_page_states_the_legal_withdrawal_period(): void
    {
        $this->get('/paginas/entrega-e-devolucoes')
            ->assertOk()
            ->assertSee('7 dias corridos', false)
            ->assertSee('art. 49', false);
    }

    public function test_delivery_page_links_to_contact_and_catalog(): void
    {
        $this->get('/paginas/entrega-e-devolucoes')
            ->assertOk()
            ->assertSee('href="'.route('pages.show', 'contato').'"', false)
            ->assertSee('href="'.route('catalog.index').'"', false);
    }

    public function test_faq_items_are_collapsible_details(): void
    {
        $this->get('/paginas/entrega-e-devolucoes')
            ->assertOk()
            ->assertSee('<details', false)
            ->assertSee('Preciso criar uma conta para comprar?');
    }
}
