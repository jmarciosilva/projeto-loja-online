<header class="admin-topbar border-b border-gray-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">

        <div class="flex min-w-0 items-center gap-2 sm:gap-4">
            <h1 class="min-w-0 break-words text-sm font-semibold tracking-tight sm:text-base">
                @yield('title', 'Painel da loja')
            </h1>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="shrink-0 text-xs font-medium text-gray-600 hover:text-gray-950 focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none sm:text-sm">
                Ver loja<span class="sr-only"> (abre em nova aba)</span>
                <span aria-hidden="true">↗</span>
            </a>
        </div>

        <div class="flex items-center gap-3">
            @auth
                <span class="hidden text-sm text-gray-600 sm:inline">
                    {{ auth()->user()->name }}
                </span>
            @endauth

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none">
                    Sair
                </button>
            </form>
        </div>

    </div>
</header>
