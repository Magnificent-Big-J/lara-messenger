<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $file = null;
        if ($this->type === 'file') {
            $decoded = json_decode((string) $this->body, true);
            if (is_array($decoded)) {
                $file = $decoded;
            }
        }

        return [
            'id' => $this->id,
            'conversation_id' => $this->conversation_id,
            'user_id' => $this->user_id,
            'type' => $this->type,
            'body' => $this->body,
            'file' => $file,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
