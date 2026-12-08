<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Configuração SMTP da loja. Uma única linha; o acesso é feito por
 * MailSettingsService, que também a aplica ao envio de e-mails.
 *
 * `password` é cifrado em repouso com a APP_KEY e nunca é exibido de volta na tela.
 */
class MailSetting extends Model
{
    protected $table = 'mail_settings';

    /** @var list<string> */
    protected $fillable = [
        'host',
        'port',
        'encryption',
        'username',
        'password',
        'from_address',
        'from_name',
    ];

    /** @var list<string> */
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'password' => 'encrypted',
        ];
    }
}
