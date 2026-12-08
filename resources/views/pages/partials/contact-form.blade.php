{{--
    Formulário de contato exibido abaixo da página "contato".
    Recebe: $contactAvailable (bool).
--}}
<section id="formulario-contato" aria-labelledby="formulario-contato-titulo" class="relative scroll-mt-24 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
    <h2 id="formulario-contato-titulo" class="text-2xl font-bold tracking-tight text-gray-900">Envie uma mensagem</h2>
    <p class="mt-2 text-sm text-gray-600">Responderemos no e-mail que você informar.</p>

    @if (session('status'))
        <div role="status" class="mt-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-medium text-red-800">Revise os campos abaixo:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (! $contactAvailable)
        <p class="mt-6 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
            O formulário está indisponível no momento. Use os canais informados acima.
        </p>
    @else
        <form method="POST" action="{{ route('contact.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2" novalidate>
            @csrf

            {{-- Campo-isca: escondido de quem usa o site; robôs costumam preenchê-lo. --}}
            <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                <label for="website">Não preencha este campo</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label for="contato-nome" class="block text-sm font-medium text-gray-900">Nome</label>
                <input id="contato-nome" name="name" type="text" value="{{ old('name') }}" required maxlength="120" autocomplete="name"
                       @error('name') aria-invalid="true" aria-describedby="contato-nome-erro" @enderror
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-gray-900 @error('name') border-red-400 @enderror">
                @error('name')<p id="contato-nome-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="contato-email" class="block text-sm font-medium text-gray-900">E-mail</label>
                <input id="contato-email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"
                       @error('email') aria-invalid="true" aria-describedby="contato-email-erro" @enderror
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-gray-900 @error('email') border-red-400 @enderror">
                @error('email')<p id="contato-email-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="contato-assunto" class="block text-sm font-medium text-gray-900">Assunto <span class="font-normal text-gray-500">(opcional)</span></label>
                <input id="contato-assunto" name="subject" type="text" value="{{ old('subject') }}" maxlength="150"
                       @error('subject') aria-invalid="true" aria-describedby="contato-assunto-erro" @enderror
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-gray-900 @error('subject') border-red-400 @enderror">
                @error('subject')<p id="contato-assunto-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="contato-mensagem" class="block text-sm font-medium text-gray-900">Mensagem</label>
                <textarea id="contato-mensagem" name="message" rows="6" required minlength="10" maxlength="3000"
                          @error('message') aria-invalid="true" aria-describedby="contato-mensagem-erro" @enderror
                          class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-gray-900 @error('message') border-red-400 @enderror">{{ old('message') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Entre 10 e 3.000 caracteres.</p>
                @error('message')<p id="contato-mensagem-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <button type="submit"
                        class="theme-bg-action theme-focus inline-flex min-h-12 items-center justify-center rounded-xl px-6 text-base font-bold shadow-sm transition-colors">
                    Enviar mensagem
                </button>
            </div>
        </form>
    @endif
</section>
