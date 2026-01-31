<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Rainwaves\LaraMessenger\Domain\Chat\DTO\CreateGroupConversationData;
use Rainwaves\LaraMessenger\Domain\Chat\DTO\SendMessageData;
use Rainwaves\LaraMessenger\Domain\Chat\Models\Conversation;
use Rainwaves\LaraMessenger\Domain\Chat\Models\Message;

interface ChatServiceContract
{
    public function getSidebar(int $authUserId, ?string $query = null): array;

    public function getOrCreateDirectConversation(int $authUserId, int $otherUserId): Conversation;

    public function createGroupConversation(int $authUserId, CreateGroupConversationData $data): Conversation;

    public function getConversation(int $authUserId, int $conversationId): Conversation;

    public function getMessages(int $authUserId, int $conversationId, int $perPage = 30): LengthAwarePaginator;

    public function sendMessage(int $authUserId, SendMessageData $data): Message;

    public function markRead(int $authUserId, int $conversationId): void;
}
