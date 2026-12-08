@extends('layouts.app')

{{-- Modelo compartilhado das páginas institucionais de texto (ajuda, garantias, privacidade,
     termos e acessibilidade). Mantém o visual de "Quem somos": faixa de apresentação e cartão de
     conteúdo. O texto continua vindo do CMS, por isso segue editável no painel de Páginas.
     Recebe: $page e $content (HTML já sanitizado pelo PageContentRenderer). --}}
@section('title'){{ $page->meta_title ?: $page->title }}@endsection

@section('meta')
    @if (filled($page->meta_description))
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
@endsection

@section('content')
    <div class="space-y-10 sm:space-y-14">

        <section aria-labelledby="institucional-titulo" class="about-hero relative overflow-hidden rounded-3xl px-6 py-12 text-white shadow-lg sm:px-12 sm:py-16">
            <p class="text-sm font-semibold tracking-widest uppercase text-white/80">Central de ajuda</p>
            <h1 id="institucional-titulo" class="mt-3 max-w-2xl text-4xl font-bold tracking-tight !text-white sm:text-5xl">
                {{ $page->title }}
            </h1>
            @if (filled($page->meta_description))
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">{{ $page->meta_description }}</p>
            @endif
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('pages.show', 'central-de-ajuda') }}"
                   class="theme-focus inline-flex min-h-12 items-center rounded-xl border border-white/60 px-6 text-sm font-semibold !text-white transition-colors hover:bg-white/10">
                    Voltar à central de ajuda
                </a>
            </div>
        </section>

        <article aria-labelledby="institucional-titulo" class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="institutional-prose">
                {!! $content !!}
            </div>
        </article>

        <section aria-labelledby="institucional-contato" class="rounded-3xl bg-gray-50 px-6 py-10 text-center sm:px-10">
            <h2 id="institucional-contato" class="text-xl font-bold tracking-tight text-gray-900">Ainda tem dúvidas?</h2>
            <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-gray-600">Escreva para a nossa equipe pela página de contato.</p>
            <a href="{{ route('pages.show', 'contato') }}"
               class="theme-bg-action theme-focus mt-6 inline-flex min-h-12 items-center rounded-xl px-6 text-sm font-bold shadow-sm transition-colors">
                Falar com a equipe
            </a>
        </section>
    </div>
@endsection
