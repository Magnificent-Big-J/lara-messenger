<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationMember extends Model
{
    protected $fillable = ['conversation_id', 'user_id', 'role', 'last_read_at'];

    protected $casts = [
        'last_read_at' => 'datetime',
    ];

    public function getTable(): string
    {
        return config('messengerx.tables.conversation_members');
    }
}
