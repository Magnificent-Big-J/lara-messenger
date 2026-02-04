<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function user(): BelongsTo
    {
        $userModel = config('messengerx.user_model', \App\Models\User::class);

        return $this->belongsTo($userModel, 'user_id');
    }
}
