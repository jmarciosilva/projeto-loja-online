@extends('layouts.admin')

@section('title', 'Mensagem de '.$contactMessage->name)

@section('content')
    <div class="max-w-3xl space-y-6">

        <a href="{{ route('admin.contact-messages.index') }}" class="text-sm font-medium text-gray-700 underline underline-offset-2 focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none">← Voltar às mensagens</a>

        @if (session('status'))
            <div role="status" class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section aria-labelledby="mensagem-titulo" class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="mensagem-titulo" class="text-lg font-semibold tracking-tight">{{ $contactMessage->subject ?: 'Sem assunto' }}</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        De <strong>{{ $contactMessage->name }}</strong>
                        &lt;<a href="mailto:{{ $contactMessage->email }}" class="underline underline-offset-2">{{ $contactMessage->email }}</a>&gt;
                        · recebida em {{ $contactMessage->created_at?->format('d/m/Y H:i') }}
                    </p>
                </div>
                @if ($contactMessage->replied_at)
                    <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Respondida em {{ $contactMessage->replied_at->format('d/m/Y H:i') }}</span>
                @endif
            </div>

            <div class="mt-6 rounded-lg bg-gray-50 p-4 text-sm leading-relaxed text-gray-900">{!! nl2br(e($contactMessage->message)) !!}</div>
        </section>

        @if ($contactMessage->replies->isNotEmpty())
            <section aria-labelledby="historico-titulo" class="space-y-4">
                <h3 id="historico-titulo" class="text-base font-semibold tracking-tight">Histórico de respostas</h3>
                @foreach ($contactMessage->replies as $reply)
                    <article class="rounded-xl border border-gray-200 bg-white p-5">
                        <p class="text-xs text-gray-600">
                            Enviada em {{ $reply->created_at?->format('d/m/Y H:i') }}
                            por {{ $reply->author?->name ?? 'equipe' }}
                            para {{ $reply->to_address }}
                        </p>
                        <p class="mt-1 text-sm font-medium text-gray-900">{{ $reply->subject }}</p>
                        <div class="mt-3 text-sm leading-relaxed text-gray-800">{!! nl2br(e($reply->body)) !!}</div>
                    </article>
                @endforeach
            </section>
        @endif

        <section aria-labelledby="responder-titulo" class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8">
            <h3 id="responder-titulo" class="text-base font-semibold tracking-tight">Responder</h3>

            @if ($storeAddress === null)
                <p class="mt-3 text-sm text-amber-900">
                    Configure o e-mail da loja em <a href="{{ route('admin.settings.mail.edit') }}" class="underline underline-offset-2">Configurações &gt; E-mail</a> para responder por aqui.
                </p>
            @else
                <p class="mt-1 text-sm text-gray-600">
                    A resposta sai de <strong>{{ $storeAddress }}</strong> para <strong>{{ $contactMessage->email }}</strong>.
                    Quando o cliente responder, a mensagem volta para a caixa da loja.
                </p>

                <form method="POST" action="{{ route('admin.contact-messages.reply', $contactMessage) }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="body" class="block text-sm font-medium text-gray-900">Sua resposta</label>
                        <textarea id="body" name="body" rows="7" required minlength="10" maxlength="5000"
                                  @error('body') aria-invalid="true" aria-describedby="body-erro" @enderror
                                  class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none @error('body') border-red-400 @enderror">{{ old('body') }}</textarea>
                        @error('body')<p id="body-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit"
                            class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-gray-700 focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none">
                        Enviar resposta
                    </button>
                </form>
            @endif
        </section>
    </div>
@endsection
