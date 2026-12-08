@extends('layouts.app')

{{-- Página institucional "Quem somos". Layout próprio: os textos estão no template,
     e não no CMS, porque o Markdown do CMS não aceita blocos visuais. O título e a
     descrição de SEO continuam vindo do registro da página. --}}
@section('title'){{ $page->meta_title ?: $page->title }}@endsection

@section('meta')
    @if (filled($page->meta_description))
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
@endsection

@section('content')
    <div class="space-y-14 sm:space-y-20">

        {{-- Apresentação --}}
        <section aria-labelledby="sobre-titulo" class="about-hero relative overflow-hidden rounded-3xl px-6 py-14 text-white shadow-lg sm:px-12 sm:py-20">
            <p class="text-sm font-semibold tracking-widest uppercase text-white/80">Quem somos</p>
            <h1 id="sobre-titulo" class="mt-3 max-w-2xl text-4xl font-bold tracking-tight !text-white sm:text-5xl">
                Variedade que surpreende!
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">
                A UAU NetShopping é uma loja online de operação própria, criada para reunir produtos variados,
                de livros a artesanato, com informações claras e uma compra simples, sem cadastro.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog.index') }}"
                   class="theme-bg-action theme-focus inline-flex min-h-12 items-center rounded-xl px-6 text-sm font-bold shadow-sm transition-colors">
                    Ver produtos
                </a>
                <a href="{{ route('pages.show', 'contato') }}"
                   class="theme-focus inline-flex min-h-12 items-center rounded-xl border border-white/60 px-6 text-sm font-semibold !text-white transition-colors hover:bg-white/10">
                    Fale com a gente
                </a>
            </div>
        </section>

        {{-- Proposta --}}
        <section aria-labelledby="proposta-titulo" class="grid gap-8 md:grid-cols-[1fr_1.2fr] md:items-start">
            <div>
                <p class="text-sm font-semibold tracking-widest text-gray-500 uppercase">Nossa proposta</p>
                <h2 id="proposta-titulo" class="mt-2 text-3xl font-bold tracking-tight text-gray-900">
                    Escolhemos com cuidado e mostramos com clareza.
                </h2>
            </div>
            <div class="space-y-4 text-base leading-relaxed text-gray-700">
                <p>
                    Não queremos vender tudo. Escolhemos itens que combinam com quem gosta de ler, criar e presentear,
                    e apresentamos cada um com foto, descrição e preço claros.
                </p>
                <p>
                    A ideia é simples: você deve saber exatamente o que está comprando antes de finalizar o pedido.
                </p>
            </div>
        </section>

        {{-- Valores --}}
        <section aria-labelledby="valores-titulo">
            <h2 id="valores-titulo" class="sr-only">Nossos valores</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                @php
                    $valores = [
                        ['titulo' => 'Curadoria', 'texto' => 'Selecionamos itens que combinam com o nosso público, em vez de um catálogo sem critério.', 'icone' => 'M5 3h14a2 2 0 0 1 2 2v14l-4-3H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z'],
                        ['titulo' => 'Transparência', 'texto' => 'Nos itens usados, o estado de conservação é descrito com detalhes no anúncio, para uma escolha segura.', 'icone' => 'M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z'],
                        ['titulo' => 'Compra sem cadastro', 'texto' => 'Você não precisa criar conta. Basta informar os dados de entrega ao finalizar o pedido.', 'icone' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-7 9a7 7 0 0 1 14 0'],
                        ['titulo' => 'Canal aberto', 'texto' => 'Dúvidas sobre produtos, prazos ou trocas podem ser enviadas pelo formulário de contato.', 'icone' => 'M4 5h16v11H7l-3 3V5z'],
                    ];
                @endphp
                @foreach ($valores as $valor)
                    <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                        <span class="flex size-12 items-center justify-center rounded-xl bg-gray-100 text-[var(--color-primary)]">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $valor['icone'] }}"/>
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">{{ $valor['titulo'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $valor['texto'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Categorias --}}
        <section aria-labelledby="categorias-titulo" class="rounded-3xl bg-gray-50 px-6 py-10 sm:px-10">
            <h2 id="categorias-titulo" class="text-2xl font-bold tracking-tight text-gray-900">O que você encontra aqui</h2>
            <ul class="mt-6 flex flex-wrap gap-3">
                @foreach (['Livros', 'Artesanato', 'Lãs e linhas', 'Presentes e outros itens'] as $categoria)
                    <li class="rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-800">{{ $categoria }}</li>
                @endforeach
            </ul>
        </section>

        {{-- Como funciona --}}
        <section aria-labelledby="como-titulo">
            <p class="text-sm font-semibold tracking-widest text-gray-500 uppercase">Como funciona</p>
            <h2 id="como-titulo" class="mt-2 text-3xl font-bold tracking-tight text-gray-900">Três passos até o seu pedido</h2>

            <ol class="mt-8 grid gap-6 md:grid-cols-3">
                <li class="relative rounded-2xl border border-gray-200 bg-white p-6">
                    <span class="theme-bg-primary inline-flex size-10 items-center justify-center rounded-full text-base font-bold">1</span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Explore</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">Navegue pelas categorias e veja fotos, descrições e preços de cada produto.</p>
                </li>
                <li class="relative rounded-2xl border border-gray-200 bg-white p-6">
                    <span class="theme-bg-primary inline-flex size-10 items-center justify-center rounded-full text-base font-bold">2</span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Escolha</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">Adicione ao carrinho. Preço e disponibilidade são conferidos novamente no momento da compra.</p>
                </li>
                <li class="relative rounded-2xl border border-gray-200 bg-white p-6">
                    <span class="theme-bg-primary inline-flex size-10 items-center justify-center rounded-full text-base font-bold">3</span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Finalize</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">Informe os dados de entrega e confira o total antes de confirmar. Para prazos e trocas, veja <a href="{{ route('pages.show', 'entrega-e-devolucoes') }}" class="font-medium underline underline-offset-2">entrega e devoluções</a>.</p>
                </li>
            </ol>
        </section>

        {{-- Chamada final --}}
        <section aria-labelledby="cta-titulo" class="rounded-3xl border border-gray-200 bg-white px-6 py-12 text-center shadow-sm sm:px-12">
            <h2 id="cta-titulo" class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Pronto para encontrar algo especial?</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-600">
                Explore a vitrine ou escreva para nós se tiver alguma dúvida antes de comprar.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('catalog.index') }}"
                   class="theme-bg-action theme-focus inline-flex min-h-12 items-center rounded-xl px-6 text-sm font-bold shadow-sm transition-colors">
                    Explorar produtos
                </a>
                <a href="{{ route('pages.show', 'contato') }}"
                   class="theme-focus inline-flex min-h-12 items-center rounded-xl border border-gray-300 px-6 text-sm font-semibold text-gray-900 transition-colors hover:bg-gray-50">
                    Falar com a equipe
                </a>
            </div>
        </section>
    </div>
@endsection
