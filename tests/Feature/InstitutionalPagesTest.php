<?php

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionalPagesTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0: string, 1: string}> */
    public static function institutionalPages(): array
    {
        return [
            'central de ajuda' => ['central-de-ajuda', 'Central de ajuda'],
            'nossas garantias' => ['nossas-garantias', 'Nossas garantias'],
            'segurança e privacidade' => ['seguranca-e-privacidade', 'Segurança e privacidade'],
            'política de privacidade' => ['politica-de-privacidade', 'Política de privacidade'],
            'termos de uso' => ['termos-de-uso-do-comprador', 'Termos de uso do comprador'],
            'acessibilidade' => ['acessibilidade', 'Acessibilidade'],
        ];
    }

    /** @dataProvider institutionalPages */
    public function test_institutional_pages_use_the_shared_layout(string $slug, string $title): void
    {
        Page::query()->create([
            'title' => $title,
            'slug' => $slug,
            'content' => "## Seção de teste\n\nTexto de teste para a página.",
            'status' => PageStatus::Published,
            'meta_description' => 'Descrição de teste para '.$title.'.',
        ]);

        $this->get('/paginas/'.$slug)
            ->assertOk()
            ->assertSee('about-hero', false)
            ->assertSee('institutional-prose', false)
            ->assertSee('<h1', false)
            ->assertSee($title)
            ->assertSee('Descrição de teste para '.$title.'.', false)
            ->assertSee('Seção de teste', false);
    }
}
