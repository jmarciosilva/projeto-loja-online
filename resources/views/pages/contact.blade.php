@extends('layouts.app')

{{-- Página de contato com layout próprio, no mesmo padrão da página "Quem somos".
     Os textos estão no template; o título e a descrição de SEO vêm do registro da página.
     O formulário é o mesmo partial de sempre, então o envio e as proteções não mudam. --}}
@section('title'){{ $page->meta_title ?: $page->title }}@endsection

@section('meta')
    @if (filled($page->meta_description))
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
@endsection

@section('content')
    <div class="space-y-14 sm:space-y-20">

        {{-- Apresentação --}}
        <section aria-labelledby="contato-titulo" class="about-hero relative overflow-hidden rounded-3xl px-6 py-14 text-white shadow-lg sm:px-12 sm:py-20">
            <p class="text-sm font-semibold tracking-widest uppercase text-white/80">Fale conosco</p>
            <h1 id="contato-titulo" class="mt-3 max-w-2xl text-4xl font-bold tracking-tight !text-white sm:text-5xl">
                Estamos prontos para ajudar.
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">
                Dúvidas sobre produtos, entregas ou trocas? Escolha o canal que preferir e responderemos pelo e-mail que você informar.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#formulario-contato"
                   class="theme-bg-action theme-focus inline-flex min-h-12 items-center rounded-xl px-6 text-sm font-bold shadow-sm transition-colors">
                    Enviar mensagem
                </a>
                <a href="{{ route('pages.show', 'entrega-e-devolucoes') }}"
                   class="theme-focus inline-flex min-h-12 items-center rounded-xl border border-white/60 px-6 text-sm font-semibold !text-white transition-colors hover:bg-white/10">
                    Entrega e devoluções
                </a>
            </div>
        </section>

        {{-- Canais --}}
        <section aria-labelledby="canais-titulo">
            <h2 id="canais-titulo" class="sr-only">Canais de atendimento</h2>
            <div class="grid gap-5 md:grid-cols-3">

                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-gray-100 text-[var(--color-primary)]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v11H7l-3 3V5z"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Formulário</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">Envie sua mensagem direto por aqui. É o jeito mais rápido de nos contatar.</p>
                    <a href="#formulario-contato" class="mt-4 inline-block text-sm font-semibold text-[var(--color-primary)] underline underline-offset-2">Ir para o formulário</a>
                </article>

                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-gray-100 text-[var(--color-primary)]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M3 7v10h18V7H3z"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">E-mail</h3>
                    @if ($storeAddress)
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">Prefere escrever do seu próprio programa de e-mail?</p>
                        <a href="mailto:{{ $storeAddress }}" class="mt-4 inline-block break-all text-sm font-semibold text-[var(--color-primary)] underline underline-offset-2">{{ $storeAddress }}</a>
                    @else
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">O endereço de e-mail será divulgado em breve. Por enquanto, use o formulário.</p>
                    @endif
                </article>

                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-gray-100 text-[var(--color-primary)]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 6v4l3 2"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Respostas rápidas</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">Muitas dúvidas já estão respondidas nas páginas de entrega e de sobre a loja.</p>
                    <div class="mt-4 flex flex-col gap-2 text-sm">
                        <a href="{{ route('pages.show', 'entrega-e-devolucoes') }}" class="font-semibold text-[var(--color-primary)] underline underline-offset-2">Entrega e devoluções</a>
                        <a href="{{ route('pages.show', 'sobre-a-loja') }}" class="font-semibold text-[var(--color-primary)] underline underline-offset-2">Sobre a loja</a>
                    </div>
                </article>
            </div>
        </section>

        {{-- Formulário e orientações --}}
        <section aria-labelledby="orientacoes-titulo" class="grid gap-10 lg:grid-cols-[1fr_1.3fr] lg:items-start">
            <div class="space-y-6">
                <div>
                    <p class="text-sm font-semibold tracking-widest text-gray-500 uppercase">Antes de escrever</p>
                    <h2 id="orientacoes-titulo" class="mt-2 text-3xl font-bold tracking-tight text-gray-900">Ajude-nos a responder melhor</h2>
                </div>

                <ul class="space-y-4 text-sm leading-relaxed text-gray-700">
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="mt-1 size-2 shrink-0 rounded-full bg-[var(--color-accent)]"></span>
                        <span><strong class="text-gray-900">Seu nome completo,</strong> para identificarmos a sua mensagem.</span>
                    </li>
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="mt-1 size-2 shrink-0 rounded-full bg-[var(--color-accent)]"></span>
                        <span><strong class="text-gray-900">O produto de interesse,</strong> pelo nome ou pelo link da página do produto.</span>
                    </li>
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="mt-1 size-2 shrink-0 rounded-full bg-[var(--color-accent)]"></span>
                        <span><strong class="text-gray-900">Para itens usados,</strong> a dúvida específica sobre o estado, como marcas de uso, páginas ou acabamento.</span>
                    </li>
                    <li class="flex gap-3">
                        <span aria-hidden="true" class="mt-1 size-2 shrink-0 rounded-full bg-[var(--color-accent)]"></span>
                        <span><strong class="text-gray-900">Para trocas ou problemas com um pedido,</strong> o número do pedido e o e-mail usado na compra.</span>
                    </li>
                </ul>

                <p class="rounded-2xl bg-gray-50 p-5 text-sm leading-relaxed text-gray-700">
                    <strong class="text-gray-900">Compra sem cadastro.</strong>
                    Você não precisa criar conta para tirar dúvidas nem para comprar.
                </p>
            </div>

            @include('pages.partials.contact-form', ['contactAvailable' => $contactAvailable])
        </section>
    </div>
@endsection
