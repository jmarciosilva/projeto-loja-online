@extends('layouts.app')

{{-- Página de entrega e devoluções com layout próprio, no mesmo padrão de "Quem somos" e "Contato".
     Os textos estão no template. Só entram regras já definidas ou garantidas por lei: prazos,
     valores de frete e condições de troca dependem de políticas que a loja ainda vai confirmar. --}}
@section('title'){{ $page->meta_title ?: $page->title }}@endsection

@section('meta')
    @if (filled($page->meta_description))
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
@endsection

@section('content')
    <div class="space-y-14 sm:space-y-20">

        {{-- Apresentação --}}
        <section aria-labelledby="entrega-titulo" class="about-hero relative overflow-hidden rounded-3xl px-6 py-14 text-white shadow-lg sm:px-12 sm:py-20">
            <p class="text-sm font-semibold tracking-widest uppercase text-white/80">Entrega e devoluções</p>
            <h1 id="entrega-titulo" class="mt-3 max-w-2xl text-4xl font-bold tracking-tight !text-white sm:text-5xl">
                Da vitrine até a sua porta.
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">
                Veja como funciona a entrega, o que esperar do prazo e como resolver trocas e devoluções com tranquilidade.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog.index') }}"
                   class="theme-bg-action theme-focus inline-flex min-h-12 items-center rounded-xl px-6 text-sm font-bold shadow-sm transition-colors">
                    Ver produtos
                </a>
                <a href="{{ route('pages.show', 'contato') }}"
                   class="theme-focus inline-flex min-h-12 items-center rounded-xl border border-white/60 px-6 text-sm font-semibold !text-white transition-colors hover:bg-white/10">
                    Tirar uma dúvida
                </a>
            </div>
        </section>

        {{-- Entrega: passos --}}
        <section aria-labelledby="entrega-passos-titulo">
            <p class="text-sm font-semibold tracking-widest text-gray-500 uppercase">Entrega</p>
            <h2 id="entrega-passos-titulo" class="mt-2 text-3xl font-bold tracking-tight text-gray-900">Como funciona a entrega</h2>

            <ol class="mt-8 grid gap-6 md:grid-cols-3">
                <li class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <span class="theme-bg-primary inline-flex size-10 items-center justify-center rounded-full text-base font-bold">1</span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Informe o CEP</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">Na finalização do pedido, digite o CEP de entrega. O endereço é preenchido automaticamente.</p>
                </li>
                <li class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <span class="theme-bg-primary inline-flex size-10 items-center justify-center rounded-full text-base font-bold">2</span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Escolha a opção</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">Você verá as modalidades de entrega disponíveis para o seu endereço, com o valor e o prazo de cada uma.</p>
                </li>
                <li class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <span class="theme-bg-primary inline-flex size-10 items-center justify-center rounded-full text-base font-bold">3</span>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">Confira antes de pagar</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">O total do pedido, com a entrega incluída, aparece antes da confirmação. Sem surpresas no pagamento.</p>
                </li>
            </ol>

            <p class="mt-6 rounded-2xl bg-gray-50 p-5 text-sm leading-relaxed text-gray-700">
                <strong class="text-gray-900">Produtos usados:</strong> a condição de cada item está descrita no anúncio. Antes de comprar, confira essa descrição.
            </p>
        </section>

        {{-- Trocas e devoluções --}}
        <section aria-labelledby="devolucoes-titulo" class="rounded-3xl bg-gray-50 px-6 py-12 sm:px-10">
            <p class="text-sm font-semibold tracking-widest text-gray-500 uppercase">Trocas e devoluções</p>
            <h2 id="devolucoes-titulo" class="mt-2 text-3xl font-bold tracking-tight text-gray-900">Compre com tranquilidade</h2>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">Direito de desistência</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Em compras online, você pode desistir em até <strong class="text-gray-900">7 dias corridos</strong>
                        a partir do recebimento, conforme o Código de Defesa do Consumidor (art. 49).
                    </p>
                </article>
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">Defeito ou item diferente</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Se o produto chegar com defeito ou diferente do anunciado, fale com a gente assim que receber.
                        Vamos orientar a troca ou a devolução.
                    </p>
                </article>
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">Itens usados</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        O estado de conservação é descrito com detalhes no anúncio. Se o item não corresponder
                        à descrição, entre em contato para resolvermos juntos.
                    </p>
                </article>
            </div>
        </section>

        {{-- Perguntas frequentes --}}
        <section aria-labelledby="faq-titulo" class="mx-auto max-w-3xl">
            <p class="text-center text-sm font-semibold tracking-widest text-gray-500 uppercase">Dúvidas comuns</p>
            <h2 id="faq-titulo" class="mt-2 text-center text-3xl font-bold tracking-tight text-gray-900">Perguntas frequentes</h2>

            <div class="mt-8 divide-y divide-gray-200 rounded-2xl border border-gray-200 bg-white shadow-sm">
                @php
                    $perguntas = [
                        ['pergunta' => 'Preciso criar uma conta para comprar?', 'resposta' => 'Não. Você pode comprar sem cadastro. Basta informar os dados de entrega ao finalizar o pedido.'],
                        ['pergunta' => 'O que faço se o produto chegar danificado?', 'resposta' => 'Não aceite a entrega, se possível, ou registre o problema e nos avise em seguida, com fotos do produto e da embalagem.'],
                        ['pergunta' => 'Posso trocar um livro usado por outro?', 'resposta' => 'Depende da disponibilidade e da descrição do anúncio. Fale com a gente pelo contato e analisamos o seu caso.'],
                    ];
                @endphp
                @foreach ($perguntas as $item)
                    <details class="group p-5 sm:p-6">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-left text-base font-semibold text-gray-900 focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-gray-900 [&::-webkit-details-marker]:hidden">
                            {{ $item['pergunta'] }}
                            <span aria-hidden="true" class="text-xl text-[var(--color-accent)] transition-transform group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $item['resposta'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- Chamada final --}}
        <section aria-labelledby="entrega-cta-titulo" class="rounded-3xl border border-gray-200 bg-white px-6 py-12 text-center shadow-sm sm:px-12">
            <h2 id="entrega-cta-titulo" class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Ainda tem dúvidas?</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-600">
                Escreva para a nossa equipe. Informe o produto ou o número do pedido, se já tiver um.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('pages.show', 'contato') }}"
                   class="theme-bg-action theme-focus inline-flex min-h-12 items-center rounded-xl px-6 text-sm font-bold shadow-sm transition-colors">
                    Falar com a equipe
                </a>
                <a href="{{ route('catalog.index') }}"
                   class="theme-focus inline-flex min-h-12 items-center rounded-xl border border-gray-300 px-6 text-sm font-semibold text-gray-900 transition-colors hover:bg-gray-50">
                    Explorar produtos
                </a>
            </div>
        </section>
    </div>
@endsection
