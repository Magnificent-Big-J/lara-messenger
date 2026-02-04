<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Resources\MessageResource;
use Rainwaves\LaraMessenger\Domain\Chat\Models\Message;

class MessageSent implements ShouldBroadcastNow
{
    public function __construct(
        public Message $message,
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel("conversation.{$this->message->conversation_id}");
    }

    public function broadcastAs(): string
    {
        return 'MessageSent';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => MessageResource::make($this->message)->resolve(),
        ];
    }
}
