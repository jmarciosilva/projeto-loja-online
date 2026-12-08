<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * `website` é um campo-isca (honeypot): fica escondido do visitante humano.
     * Quem o preenche é, quase sempre, um robô; o controller finge sucesso sem enviar.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            // Sem quebras de linha: evita injeção de cabeçalhos no e-mail.
            'subject' => ['nullable', 'string', 'max:150', 'regex:/^[^\r\n]*$/'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'subject' => 'assunto',
            'message' => 'mensagem',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.email' => 'Informe um e-mail válido para podermos responder.',
            'subject.regex' => 'O assunto não pode ter quebras de linha.',
            'message.min' => 'Escreva uma mensagem com pelo menos 10 caracteres.',
        ];
    }
}
