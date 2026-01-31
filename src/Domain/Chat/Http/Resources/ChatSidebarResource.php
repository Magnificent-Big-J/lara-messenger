<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatSidebarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'chats' => ConversationResource::collection($this['chats'] ?? []),
            'contacts' => $this['contacts'] ?? [],
        ];
    }
}
