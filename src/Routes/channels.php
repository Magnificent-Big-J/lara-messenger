<?php

use Illuminate\Support\Facades\Broadcast;
use Rainwaves\LaraMessenger\Domain\Chat\Models\ConversationMember;

Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    return ConversationMember::query()
        ->where('conversation_id', (int) $conversationId)
        ->where('user_id', (int) $user->id)
        ->exists();
});

Broadcast::channel('chat', function ($user) {
    return [
        'id' => (int) $user->id,
        'name' => $user->name ?? null,
        'email' => $user->email ?? null,
    ];
});
