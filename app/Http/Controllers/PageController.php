<?php

namespace App\Http\Controllers;

use App\Services\MailSettingsService;
use App\Services\PageContentRenderer;
use App\Services\PageService;
use Illuminate\View\View;

/**
 * Exibição pública das páginas estáticas.
 *
 * Fino de propósito: a regra de publicação vive no `PageService` e a conversão
 * de Markdown no `PageContentRenderer`. O controller apenas traduz a ausência
 * de página publicada em 404.
 *
 * O 404 é deliberado — e não 403 — mesmo para visitante autenticado: responder
 * "existe, mas você não pode ver" revelaria que o rascunho existe. O preview de
 * rascunhos acontece somente pela rota administrativa.
 */
class PageController extends Controller
{
    /** Slug da página "Quem somos", exibida com layout dedicado. */
    private const ABOUT_SLUG = 'sobre-a-loja';

    /** Slug da página de entrega e devoluções, exibida com layout dedicado. */
    private const DELIVERY_SLUG = 'entrega-e-devolucoes';

    /** Páginas institucionais de texto, com o modelo visual compartilhado. */
    private const INSTITUTIONAL_SLUGS = [
        'central-de-ajuda',
        'nossas-garantias',
        'seguranca-e-privacidade',
        'politica-de-privacidade',
        'termos-de-uso-do-comprador',
        'acessibilidade',
    ];

    public function show(string $slug, PageService $pages, PageContentRenderer $renderer, MailSettingsService $mail): View
    {
        $page = $pages->findPublishedBySlug($slug);

        abort_if($page === null, 404);

        // "Quem somos" e "Contato" têm layout próprio, com blocos visuais que o Markdown não expressa.
        if ($slug === self::ABOUT_SLUG) {
            return view('pages.about', ['page' => $page]);
        }

        if ($slug === self::DELIVERY_SLUG) {
            return view('pages.delivery', ['page' => $page]);
        }

        if ($slug === ContactController::PAGE_SLUG) {
            $storeAddress = $mail->storeAddress();

            return view('pages.contact', [
                'page' => $page,
                'storeAddress' => $storeAddress,
                'contactAvailable' => $storeAddress !== null,
            ]);
        }

        $content = $renderer->render($page->content);

        // Páginas de texto (ajuda, garantias, privacidade etc.) usam o mesmo visual de "Quem somos".
        if (in_array($slug, self::INSTITUTIONAL_SLUGS, true)) {
            return view('pages.institutional', ['page' => $page, 'content' => $content]);
        }

        return view('pages.show', [
            'page' => $page,
            'content' => $content,
        ]);
    }
}
