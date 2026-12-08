<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mensagem recebida pelo formulário de contato do site.
 */
class ContactMessage extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'read_at',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'replied_at' => 'datetime',
        ];
    }

    /** @return HasMany<ContactReply, $this> */
    public function replies(): HasMany
    {
        return $this->hasMany(ContactReply::class)->orderBy('created_at')->orderBy('id');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
