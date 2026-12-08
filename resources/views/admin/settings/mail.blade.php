@extends('layouts.admin')

@section('title', 'E-mail')

@section('content')
    <div class="max-w-2xl space-y-6">

        @include('admin.settings.partials.navigation')

        @if (session('status'))
            <div role="status" class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="text-sm font-medium text-red-800">Não foi possível salvar</p>
                <ul class="mt-1 space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section aria-labelledby="smtp-status" class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8">
            <h2 id="smtp-status" class="text-lg font-semibold tracking-tight">Situação do envio de e-mails</h2>
            @if ($configured)
                <p class="mt-2 text-sm text-gray-700">
                    <span class="font-semibold text-green-800">Configurado.</span>
                    Os e-mails da loja são enviados por <strong>{{ $settings->host }}:{{ $settings->port }}</strong>
                    a partir de <strong>{{ $settings->from_address }}</strong>.
                </p>
            @else
                <p class="mt-2 text-sm text-gray-700">
                    <span class="font-semibold text-amber-800">Não configurado.</span>
                    Enquanto isso, a loja usa os valores do arquivo <code>.env</code>.
                </p>
            @endif
        </section>

        <form method="POST" action="{{ route('admin.settings.mail.update') }}" class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8" novalidate>
            @csrf
            @method('PUT')

            <h2 class="text-lg font-semibold tracking-tight">Servidor SMTP</h2>
            <p class="mt-1 text-sm text-gray-600">
                Dados da conta de e-mail que enviará as mensagens da loja (confirmações, avisos e contatos).
                Para testes locais com o Mailpit, use servidor <code>mailpit</code>, porta <code>1025</code> e criptografia <em>Nenhuma</em>.
            </p>

            <div class="mt-6 grid gap-5 sm:grid-cols-[1fr_9rem]">
                <div>
                    <label for="host" class="block text-sm font-medium text-gray-900">Servidor SMTP</label>
                    <input id="host" name="host" type="text" value="{{ old('host', $settings->host) }}" required maxlength="255" autocomplete="off"
                           placeholder="smtp.seudominio.com.br"
                           @error('host') aria-invalid="true" aria-describedby="host-erro" @enderror
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none @error('host') border-red-400 @enderror">
                    @error('host')<p id="host-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="port" class="block text-sm font-medium text-gray-900">Porta</label>
                    <input id="port" name="port" type="number" inputmode="numeric" min="1" max="65535" value="{{ old('port', $settings->port ?? 587) }}" required
                           @error('port') aria-invalid="true" aria-describedby="port-erro" @enderror
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none @error('port') border-red-400 @enderror">
                    @error('port')<p id="port-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-5">
                <label for="encryption" class="block text-sm font-medium text-gray-900">Criptografia</label>
                <select id="encryption" name="encryption" required
                        class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none sm:w-72">
                    @php($criptografia = old('encryption', $settings->encryption ?? 'tls'))
                    <option value="tls" @selected($criptografia === 'tls')>TLS (STARTTLS, porta 587)</option>
                    <option value="ssl" @selected($criptografia === 'ssl')>SSL (porta 465)</option>
                    <option value="none" @selected($criptografia === 'none')>Nenhuma (somente testes locais)</option>
                </select>
                @error('encryption')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-900">Usuário</label>
                    <input id="username" name="username" type="text" value="{{ old('username', $settings->username) }}" maxlength="255" autocomplete="off"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none">
                    @error('username')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-900">Senha</label>
                    {{-- Nunca preenchida de volta: o valor salvo não sai do servidor. --}}
                    <input id="password" name="password" type="password" maxlength="500" autocomplete="new-password"
                           placeholder="{{ $passwordSaved ? 'Mantida. Preencha só para trocar' : '' }}"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none">
                    <p class="mt-2 text-xs text-gray-600">
                        @if ($passwordSaved)
                            Uma senha já está salva e será mantida se este campo ficar em branco.
                        @else
                            Guardada de forma cifrada no banco de dados.
                        @endif
                    </p>
                    @error('password')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>

            <h2 class="mt-10 text-lg font-semibold tracking-tight">Remetente</h2>
            <p class="mt-1 text-sm text-gray-600">Endereço e nome que aparecem no campo "De" de cada e-mail enviado pela loja.</p>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="from_address" class="block text-sm font-medium text-gray-900">E-mail do remetente</label>
                    <input id="from_address" name="from_address" type="email" value="{{ old('from_address', $settings->from_address) }}" required maxlength="255" autocomplete="off"
                           placeholder="contato@uaunetshopping.com.br"
                           @error('from_address') aria-invalid="true" aria-describedby="from_address-erro" @enderror
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none @error('from_address') border-red-400 @enderror">
                    @error('from_address')<p id="from_address-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="from_name" class="block text-sm font-medium text-gray-900">Nome do remetente</label>
                    <input id="from_name" name="from_name" type="text" value="{{ old('from_name', $settings->from_name ?? config('app.name')) }}" required maxlength="255"
                           @error('from_name') aria-invalid="true" aria-describedby="from_name-erro" @enderror
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none @error('from_name') border-red-400 @enderror">
                    @error('from_name')<p id="from_name-erro" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-8">
                <button type="submit"
                        class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-gray-700 focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none">
                    Salvar configuração de e-mail
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.settings.mail.test') }}" class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8">
            @csrf
            <h2 class="text-lg font-semibold tracking-tight">Enviar e-mail de teste</h2>
            <p class="mt-1 text-sm text-gray-600">Usa a configuração <strong>salva</strong>. Salve as alterações antes de testar.</p>

            <div class="mt-5 flex flex-wrap items-end gap-3">
                <div class="min-w-0 flex-1">
                    <label for="recipient" class="block text-sm font-medium text-gray-900">E-mail de destino</label>
                    <input id="recipient" name="recipient" type="email" value="{{ old('recipient', $settings->from_address) }}" required maxlength="255"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:outline-none">
                    @error('recipient')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <button type="submit" @disabled(! $configured)
                        class="rounded-lg border border-gray-900 px-4 py-2.5 text-sm font-semibold text-gray-900 transition-colors hover:bg-gray-900 hover:text-white focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50">
                    Enviar teste
                </button>
            </div>
        </form>

    </div>
@endsection
