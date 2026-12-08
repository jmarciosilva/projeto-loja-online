<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    private function createAboutPage(PageStatus $status = PageStatus::Published): void
    {
        Page::query()->create([
            'title' => 'Sobre a UAU NetShopping',
            'slug' => 'sobre-a-loja',
            'content' => '## Texto antigo que não deve aparecer',
            'status' => $status,
            'meta_title' => 'Quem somos · UAU NetShopping',
            'meta_description' => 'Conheça a proposta da UAU NetShopping.',
        ]);
    }

    public function test_about_page_renders_the_institutional_layout(): void
    {
        $this->createAboutPage();

        $this->get('/paginas/sobre-a-loja')
            ->assertOk()
            ->assertSee('Quem somos')
            ->assertSee('Variedade que surpreende!')
            ->assertSee('Nossos valores', false)
            ->assertSee('Como funciona')
            ->assertSee('Compra sem cadastro')
            ->assertSee('<title>Quem somos · UAU NetShopping', false)
            ->assertSee('Conheça a proposta da UAU NetShopping.', false)
            ->assertDontSee('Texto antigo que não deve aparecer');
    }

    public function test_about_page_links_to_the_catalog_and_the_contact_page(): void
    {
        $this->createAboutPage();

        $this->get('/paginas/sobre-a-loja')
            ->assertOk()
            ->assertSee('href="'.route('catalog.index').'"', false)
            ->assertSee('href="'.route('pages.show', 'contato').'"', false)
            ->assertSee('href="'.route('pages.show', 'entrega-e-devolucoes').'"', false);
    }

    public function test_unpublished_about_page_is_not_found(): void
    {
        $this->createAboutPage(PageStatus::Draft);

        $this->get('/paginas/sobre-a-loja')->assertNotFound();
    }
}
