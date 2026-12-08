<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ContactMessageService;
use App\Services\MailSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $onlyUnread = $request->boolean('nao_lidas');

        $messages = ContactMessage::query()
            ->when($onlyUnread, fn ($query) => $query->whereNull('read_at'))
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.contact-messages.index', [
            'messages' => $messages,
            'onlyUnread' => $onlyUnread,
            'unreadCount' => ContactMessage::query()->whereNull('read_at')->count(),
        ]);
    }

    public function show(ContactMessage $message, ContactMessageService $service, MailSettingsService $mail): View
    {
        $service->markRead($message);

        return view('admin.contact-messages.show', [
            'contactMessage' => $message->load('replies.author'),
            'storeAddress' => $mail->storeAddress(),
        ]);
    }

    public function reply(Request $request, ContactMessage $message, ContactMessageService $service): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'body.min' => 'Escreva uma resposta com pelo menos 10 caracteres.',
            'body.max' => 'A resposta deve ter no máximo 5.000 caracteres.',
        ]);

        try {
            $service->reply($message, $data['body'], $request->user());
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            // O tipo da falha no log, sem o texto da resposta nem credenciais.
            Log::warning('Falha ao enviar resposta de contato.', ['exception' => $exception::class]);

            return back()->withInput()->with(
                'error',
                'Não foi possível enviar a resposta. Confira a configuração de e-mail e tente novamente. Detalhe: '.$exception->getMessage(),
            );
        }

        return redirect()
            ->route('admin.contact-messages.show', $message)
            ->with('status', 'Resposta enviada para '.$message->email.' e registrada no histórico.');
    }
}
