<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Rainwaves\LaraMessenger\Domain\Chat\Contracts\ChatServiceContract;
use Rainwaves\LaraMessenger\Domain\Chat\DTO\CreateGroupConversationData;
use Rainwaves\LaraMessenger\Domain\Chat\DTO\SendMessageData;
use Rainwaves\LaraMessenger\Domain\Chat\Events\MessageSent;
use Rainwaves\LaraMessenger\Domain\Chat\Models\Conversation;
use Rainwaves\LaraMessenger\Domain\Chat\Models\ConversationMember;
use Rainwaves\LaraMessenger\Domain\Chat\Models\Message;

class ChatService implements ChatServiceContract
{
    public function getSidebar(int $authUserId, ?string $query = null): array
    {
        $conversationIds = ConversationMember::query()
            ->where('user_id', $authUserId)
            ->pluck('conversation_id');

        $chats = Conversation::query()
            ->with(['members.user'])
            ->whereIn('id', $conversationIds)
            ->when($query, function ($q) use ($query) {
                $q->where(function ($qq) use ($query) {
                    $qq->where('name', 'like', "%{$query}%")
                        ->orWhere('type', 'like', "%{$query}%");
                });
            })
            ->latest('updated_at')
            ->get();

        if ($query) {
            $needle = Str::lower($query);
            $chats = $chats->filter(function (Conversation $c) use ($authUserId, $needle) {
                $name = Str::lower((string) $c->name);
                $type = Str::lower((string) $c->type);

                if (str_contains($name, $needle) || str_contains($type, $needle)) {
                    return true;
                }

                if ($c->type === 'direct') {
                    $other = $c->members->firstWhere('user_id', '!=', $authUserId)?->user;
                    if ($other) {
                        $n = Str::lower((string) $other->name);
                        $e = Str::lower((string) $other->email);
                        return str_contains($n, $needle) || str_contains($e, $needle);
                    }
                }

                return false;
            })->values();
        }

        // Contacts are app-specific (org users, role-based users, etc.)
        // Return an empty list by default; host app can build contacts UI from its own endpoint if desired.
        return [
            'chats' => $chats,
            'contacts' => collect(),
        ];
    }

    public function getOrCreateDirectConversation(int $authUserId, int $otherUserId): Conversation
    {
        return DB::transaction(function () use ($authUserId, $otherUserId) {
            $directKey = $this->makeDirectKey($authUserId, $otherUserId);

            $existing = Conversation::query()
                ->where('type', 'direct')
                ->where('direct_key', $directKey)
                ->first();

            if ($existing) return $existing;

            // Find existing direct conversation for exactly these 2 members
            $existing = Conversation::query()
                ->where('type', 'direct')
                ->whereIn('id', function ($q) use ($authUserId, $otherUserId) {
                    $q->select('conversation_id')
                        ->from(config('messengerx.tables.conversation_members'))
                        ->whereIn('user_id', [$authUserId, $otherUserId])
                        ->groupBy('conversation_id')
                        ->havingRaw('COUNT(DISTINCT user_id) = 2');
                })
                ->first();

            if ($existing) {
                if (!$existing->direct_key) {
                    $existing->update(['direct_key' => $directKey]);
                }

                return $existing;
            }

            $conversation = Conversation::create([
                'type' => 'direct',
                'direct_key' => $directKey,
                'created_by' => $authUserId,
            ]);

            ConversationMember::create([
                'conversation_id' => $conversation->id,
                'user_id' => $authUserId,
                'role' => 'owner',
            ]);

            ConversationMember::create([
                'conversation_id' => $conversation->id,
                'user_id' => $otherUserId,
                'role' => 'member',
            ]);

            return $conversation;
        });
    }

    public function createGroupConversation(int $authUserId, CreateGroupConversationData $data): Conversation
    {
        return DB::transaction(function () use ($authUserId, $data) {
            $conversation = Conversation::create([
                'type' => 'group',
                'name' => $data->name,
                'created_by' => $authUserId,
            ]);

            $userIds = collect($data->userIds)
                ->push($authUserId)
                ->unique()
                ->values();

            foreach ($userIds as $uid) {
                ConversationMember::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => (int) $uid,
                    'role' => ((int) $uid === $authUserId) ? 'owner' : 'member',
                ]);
            }

            return $conversation;
        });
    }

    public function getConversation(int $authUserId, int $conversationId): Conversation
    {
        $conversation = Conversation::query()->findOrFail($conversationId);

        $this->assertMember($authUserId, $conversationId);

        return $conversation;
    }

    public function getMessages(int $authUserId, int $conversationId, int $perPage = 30): LengthAwarePaginator
    {
        $this->assertMember($authUserId, $conversationId);

        return Message::query()
            ->where('conversation_id', $conversationId)
            ->latest('id')
            ->paginate($perPage);
    }

    public function sendMessage(int $authUserId, SendMessageData $data): Message
    {
        $conversation = Conversation::query()->findOrFail($data->conversationId);

        $this->assertMember($authUserId, $data->conversationId);

        $msg = Message::create([
            'conversation_id' => $data->conversationId,
            'user_id' => $authUserId,
            'type' => $data->type,
            'body' => $data->body,
        ]);

        $conversation->touch();

        event(new MessageSent($msg));

        return $msg;
    }

    public function markRead(int $authUserId, int $conversationId): void
    {
        $this->assertMember($authUserId, $conversationId);

        ConversationMember::query()
            ->where('conversation_id', $conversationId)
            ->where('user_id', $authUserId)
            ->update(['last_read_at' => now()]);
    }

    private function assertMember(int $userId, int $conversationId): void
    {
        $exists = ConversationMember::query()
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->exists();

        abort_unless($exists, 403, 'Not a member of this conversation.');
    }

    private function makeDirectKey(int $userIdA, int $userIdB): string
    {
        [$min, $max] = $userIdA < $userIdB ? [$userIdA, $userIdB] : [$userIdB, $userIdA];

        return "{$min}:{$max}";
    }
}
