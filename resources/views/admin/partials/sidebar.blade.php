<aside aria-label="Área administrativa" class="admin-sidebar border-b lg:w-64 lg:shrink-0 lg:border-r lg:border-b-0">

    <div class="flex items-center gap-3 px-4 py-4 sm:px-6 lg:px-4">
        <span class="admin-brand-mark flex size-9 shrink-0 items-center justify-center rounded-lg">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 1a4 4 0 0 0-4 4v3H5.5A1.5 1.5 0 0 0 4 9.5v7A1.5 1.5 0 0 0 5.5 18h9a1.5 1.5 0 0 0 1.5-1.5v-7A1.5 1.5 0 0 0 14.5 8H14V5a4 4 0 0 0-4-4Zm2.5 7V5a2.5 2.5 0 0 0-5 0v3h5Z" clip-rule="evenodd" />
            </svg>
        </span>
        <span class="text-sm font-semibold tracking-tight text-white">Administração da loja</span>
    </div>

    <nav aria-label="Navegação administrativa" class="px-4 pb-4 sm:px-6 lg:px-4">
        {{--
            O estado ativo sai direto de routeIs(), sem serviço ou registro de
            navegação: com poucos itens, qualquer abstração custaria mais do que
            resolve. Cada novo módulo repete este mesmo padrão.

            `admin` casa apenas o dashboard; `admin.pages.*`, `admin.banners.*`,
            `admin.menus.*` e `admin.settings.*` casam as rotas de páginas,
            banners, menus e configurações. Os padrões são disjuntos, então
            nunca ficam ativos ao mesmo tempo — inclusive `admin.menus.items.*`,
            que é filho de `admin.menus.*` e mantém Menus como seção atual
            enquanto se edita um item.
        --}}
        <ul class="space-y-1">
            <li>
                <a href="{{ route('admin') }}"
                   @if (request()->routeIs('admin')) aria-current="page" @endif
                   @class([
                       'block rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                       'bg-gray-900 text-white' => request()->routeIs('admin'),
                       'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin'),
                   ])>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.media.index') }}"
                   @if (request()->routeIs('admin.media.*')) aria-current="page" @endif
                   @class([
                       'block rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                       'bg-gray-900 text-white' => request()->routeIs('admin.media.*'),
                       'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin.media.*'),
                   ])>
                    Mídia
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pages.index') }}"
                   @if (request()->routeIs('admin.pages.*')) aria-current="page" @endif
                   @class([
                       'block rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                       'bg-gray-900 text-white' => request()->routeIs('admin.pages.*'),
                       'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin.pages.*'),
                   ])>
                    Páginas
                </a>
            </li>
            <li>
                <a href="{{ route('admin.contact-messages.index') }}"
                   @if (request()->routeIs('admin.contact-messages.*')) aria-current="page" @endif
                   @class([
                       'flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                       'bg-gray-900 text-white' => request()->routeIs('admin.contact-messages.*'),
                       'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin.contact-messages.*'),
                   ])>
                    <span>Mensagens - Email</span>
                    @php($naoLidas = \App\Models\ContactMessage::query()->whereNull('read_at')->count())
                    @if ($naoLidas > 0)
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-900">{{ $naoLidas }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.banners.index') }}"
                   @if (request()->routeIs('admin.banners.*')) aria-current="page" @endif
                   @class([
                       'block rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                       'bg-gray-900 text-white' => request()->routeIs('admin.banners.*'),
                       'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin.banners.*'),
                   ])>
                    Banners
                </a>
            </li>
            <li>
                <a href="{{ route('admin.menus.index') }}"
                   @if (request()->routeIs('admin.menus.*')) aria-current="page" @endif
                   @class([
                       'block rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                       'bg-gray-900 text-white' => request()->routeIs('admin.menus.*'),
                       'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin.menus.*'),
                   ])>
                    Menus
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categories.index') }}"
                   @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif
                   class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Categorias
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products.index') }}"
                   @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                   class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Produtos
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings.edit') }}"
                   @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif
                   @class([
                       'block rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                       'bg-gray-900 text-white' => request()->routeIs('admin.settings.*'),
                       'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin.settings.*'),
                   ])>
                    Configurações
                </a>
            </li>
            @can('manage', \App\Models\ShippingSettings::class)
                <li class="pt-3">
                    <p class="px-3 pb-1 text-xs font-semibold tracking-wide text-gray-500 uppercase">Integrações</p>
                    <a href="{{ route('admin.integrations.shipping.edit') }}"
                       @if (request()->routeIs('admin.integrations.shipping.*')) aria-current="page" @endif
                       @class([
                           'block rounded-lg px-3 py-2 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none',
                           'bg-gray-900 text-white' => request()->routeIs('admin.integrations.shipping.*'),
                           'text-gray-700 hover:bg-gray-100' => ! request()->routeIs('admin.integrations.shipping.*'),
                       ])>
                        Frete
                    </a>
                </li>
            @endcan
        </ul>

        {{--
            Espaço reservado para as próximas seções do painel. Cada uma entra
            aqui somente quando a funcionalidade correspondente existir — link
            para página inexistente é caminho quebrado, não prévia.
        --}}
        <p class="mt-6 hidden border-t border-white/20 pt-4 text-xs text-white/65 lg:block">
            Novas seções aparecem aqui conforme forem implementadas.
        </p>
    </nav>

</aside>
