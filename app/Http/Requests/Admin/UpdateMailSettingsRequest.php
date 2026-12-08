<?php

namespace App\Http\Requests\Admin;

use App\Services\MailSettingsService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMailSettingsRequest extends FormRequest
{
    /**
     * Durante a Fase 2 qualquer usuário autenticado administra as configurações;
     * o middleware `auth` da rota é a barreira. Papéis são escopo da Fase 3.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'between:1,65535'],
            'encryption' => ['required', Rule::in(MailSettingsService::ENCRYPTIONS)],
            'username' => ['nullable', 'string', 'max:255'],
            // Sem `min`: a senha só é trocada quando preenchida; em branco mantém a atual.
            'password' => ['nullable', 'string', 'max:500'],
            'from_address' => ['required', 'email:rfc', 'max:255'],
            'from_name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'host' => 'servidor SMTP',
            'port' => 'porta',
            'encryption' => 'criptografia',
            'username' => 'usuário',
            'password' => 'senha',
            'from_address' => 'e-mail do remetente',
            'from_name' => 'nome do remetente',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'port.between' => 'A porta deve estar entre 1 e 65535.',
            'from_address.email' => 'Informe um e-mail válido para o remetente.',
        ];
    }
}
