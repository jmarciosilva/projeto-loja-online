@extends('layouts.admin')

@section('title', 'Mídia')

@section('content')
    <div class="space-y-6">
        <div><h2 class="text-lg font-semibold tracking-tight">Mídia</h2><p class="mt-1 text-sm text-gray-600">Biblioteca de imagens da loja.</p></div>
        @if (session('status')) <div role="status" class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div> @endif
        @if (session('error')) <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div> @endif
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="rounded-xl border border-gray-200 bg-white p-4" data-media-upload>
            @csrf
            <label for="file" class="block text-sm font-medium text-gray-900">Enviar imagem</label>
            <div class="mt-2 flex flex-wrap items-center gap-3"><input id="file" name="file" type="file" accept="image/jpeg,image/png,image/webp" required><button class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Enviar</button></div>
            <p class="mt-2 text-xs text-gray-600">Você também pode colar um print ou imagem da área de transferência com <kbd class="rounded border border-gray-300 px-1">Ctrl</kbd> + <kbd class="rounded border border-gray-300 px-1">V</kbd>. JPEG, PNG ou WebP, até 5 MB.</p>
            @error('file') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </form>

        <section hidden tabindex="-1" data-crop-panel aria-labelledby="crop-title" class="space-y-4 rounded-xl border border-gray-200 bg-white p-4 focus:outline-none">
            <h3 id="crop-title" class="text-sm font-semibold text-gray-900">Recortar imagem</h3>
            <div class="flex flex-wrap items-end gap-4 text-sm">
                <label class="flex flex-col gap-1">
                    <span class="font-medium text-gray-900">Proporção</span>
                    <select data-crop-aspect class="rounded-lg border border-gray-300 px-3 py-2">
                        <option value="3:4" selected>3:4 (capa de livro)</option>
                        <option value="1:1">1:1 (quadrada)</option>
                        <option value="4:3">4:3 (paisagem)</option>
                        <option value="original">Imagem inteira, sem recorte</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-medium text-gray-900">Tamanho do recorte</span>
                    <input type="range" min="40" max="100" value="90" data-crop-size class="w-48">
                </label>
            </div>
            <div class="max-w-full overflow-auto">
                <canvas data-crop-canvas class="block max-w-full cursor-move touch-none rounded-lg bg-gray-100" aria-label="Pré-visualização do recorte. Arraste a área para posicionar."></canvas>
            </div>
            <p data-crop-info role="status" class="text-sm text-gray-600"></p>
            <div class="flex flex-wrap gap-3">
                <button type="button" data-crop-confirm class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white disabled:opacity-60">Recortar e enviar</button>
                <button type="button" data-crop-cancel class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-900 disabled:opacity-60">Cancelar</button>
            </div>
        </section>
        @if ($media->isEmpty())
            <div class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center text-sm">Nenhuma mídia cadastrada.</div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($media as $item)
                    <article class="overflow-hidden rounded-xl border border-gray-200 bg-white"><img src="{{ $service->url($item) }}" alt="" class="h-40 w-full object-contain bg-gray-50"><div class="space-y-1 p-4 text-sm"><p class="truncate font-medium">{{ $item->original_name }}</p><p>{{ $item->width }} × {{ $item->height }} · {{ $item->mime_type }}</p><p>{{ number_format($item->size / 1024, 1, ',', '.') }} KB · {{ $item->created_at?->format('d/m/Y H:i') }}</p><form method="POST" action="{{ route('admin.media.destroy', $item) }}">@csrf @method('DELETE')<button class="mt-2 font-medium text-red-700">Excluir</button></form></div></article>
                @endforeach
            </div>
            @if ($media->hasPages()) <div>{{ $media->links() }}</div> @endif
        @endif
    </div>
@endsection
