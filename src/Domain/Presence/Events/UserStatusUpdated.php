<?php

namespace Rainwaves\LaraMessenger\Domain\Presence\Events;

use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public int $userId,
        public string $status,
        public ?string $updatedAt = null,
        public ?string $lastSeenAt = null
    ) {}

    public function broadcastOn(): PresenceChannel
    {
        return new PresenceChannel('chat');
    }

    public function broadcastAs(): string
    {
        return 'user.status.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->userId,
            'status' => $this->status,
            'updated_at' => $this->updatedAt,
            'last_seen_at' => $this->lastSeenAt,
        ];
    }
}
