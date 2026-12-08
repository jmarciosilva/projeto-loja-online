@extends('layouts.admin')

@section('title', 'Mensagens de contato')

@section('content')
    <div class="space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold tracking-tight">Mensagens de contato</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Mensagens enviadas pelo formulário da página de contato.
                </p>
            </div>
            <nav aria-label="Filtros de mensagens" class="flex gap-2">
                <a href="{{ route('admin.contact-messages.index') }}"
                   @if (! $onlyUnread) aria-current="page" @endif
                   @class([
                       'rounded-lg px-3 py-1.5 text-sm font-medium focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none',
                       'bg-gray-900 text-white' => ! $onlyUnread,
                       'border border-gray-300 text-gray-700 hover:bg-gray-50' => $onlyUnread,
                   ])>Todas</a>
                <a href="{{ route('admin.contact-messages.index', ['nao_lidas' => 1]) }}"
                   @if ($onlyUnread) aria-current="page" @endif
                   @class([
                       'rounded-lg px-3 py-1.5 text-sm font-medium focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none',
                       'bg-gray-900 text-white' => $onlyUnread,
                       'border border-gray-300 text-gray-700 hover:bg-gray-50' => ! $onlyUnread,
                   ])>Não lidas ({{ $unreadCount }})</a>
            </nav>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        @if ($messages->isEmpty())
            <div class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center text-sm text-gray-600">
                {{ $onlyUnread ? 'Nenhuma mensagem não lida.' : 'Nenhuma mensagem recebida ainda.' }}
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <caption class="sr-only">Lista de mensagens de contato</caption>
                    <thead class="bg-gray-50 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">
                        <tr>
                            <th scope="col" class="px-4 py-3">Situação</th>
                            <th scope="col" class="px-4 py-3">Nome</th>
                            <th scope="col" class="px-4 py-3">Assunto</th>
                            <th scope="col" class="px-4 py-3">Recebida em</th>
                            <th scope="col" class="px-4 py-3"><span class="sr-only">Ações</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($messages as $item)
                            <tr class="{{ $item->isRead() ? '' : 'bg-amber-50/40' }}">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($item->replied_at)
                                        <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Respondida</span>
                                    @elseif (! $item->isRead())
                                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900">Nova</span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700">Lida</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900">{{ $item->name }}</p>
                                    <p class="text-xs text-gray-600">{{ $item->email }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-800">{{ $item->subject ?: 'Sem assunto' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.contact-messages.show', $item) }}"
                                       class="font-medium text-gray-900 underline underline-offset-2 focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none">
                                        Abrir<span class="sr-only"> mensagem de {{ $item->name }}</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($messages->hasPages())
                <div>{{ $messages->links() }}</div>
            @endif
        @endif
    </div>
@endsection
