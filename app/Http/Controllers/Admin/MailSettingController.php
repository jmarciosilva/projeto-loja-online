<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendMailTestRequest;
use App\Http\Requests\Admin\UpdateMailSettingsRequest;
use App\Services\MailSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class MailSettingController extends Controller
{
    public function edit(MailSettingsService $mail): View
    {
        $settings = $mail->current();

        return view('admin.settings.mail', [
            'settings' => $settings,
            'configured' => $mail->isConfigured($settings),
            'passwordSaved' => filled($settings->password),
        ]);
    }

    public function update(UpdateMailSettingsRequest $request, MailSettingsService $mail): RedirectResponse
    {
        $mail->save($request->validated());

        return redirect()
            ->route('admin.settings.mail.edit')
            ->with('status', 'Configuração de e-mail salva. Os próximos envios usarão estes dados.');
    }

    public function test(SendMailTestRequest $request, MailSettingsService $mail): RedirectResponse
    {
        try {
            $mail->sendTest($request->validated('recipient'));
        } catch (RuntimeException $exception) {
            return redirect()->route('admin.settings.mail.edit')->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            // Mensagem do transporte, sem a senha: serve para diagnosticar host, porta e criptografia.
            Log::warning('Falha no e-mail de teste da loja.', ['exception' => $exception::class]);

            return redirect()->route('admin.settings.mail.edit')->with(
                'error',
                'Não foi possível enviar o e-mail de teste. Confira servidor, porta, criptografia e credenciais. Detalhe: '.$exception->getMessage(),
            );
        }

        return redirect()
            ->route('admin.settings.mail.edit')
            ->with('status', 'E-mail de teste enviado para '.$request->validated('recipient').'.');
    }
}
