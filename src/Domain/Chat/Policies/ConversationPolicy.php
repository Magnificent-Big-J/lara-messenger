<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Policies;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Rainwaves\LaraMessenger\Domain\Chat\Models\Conversation;
use Rainwaves\LaraMessenger\Domain\Chat\Models\ConversationMember;

class ConversationPolicy
{
    public function view(Authenticatable $user, Conversation $conversation): bool
    {
        return ConversationMember::query()
            ->where('conversation_id', $conversation->id)
            ->where('user_id', $user->id)
            ->exists();
    }

    public function sendMessage(Authenticatable $user, Conversation $conversation): bool
    {
        return $this->view($user, $conversation);
    }

    public function manageMembers(Authenticatable $user, Conversation $conversation): bool
    {
        return ConversationMember::query()
            ->where('conversation_id', $conversation->id)
            ->where('user_id', $user->id)
            ->whereIn('role', ['owner', 'admin'])
            ->exists();
    }
}
