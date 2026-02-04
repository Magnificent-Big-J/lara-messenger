<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $directUser = null;
        if ($this->type === 'direct' && $request->user()) {
            $directUser = $this->members
                ->firstWhere('user_id', '!=', $request->user()->id)
                ?->user;
        }

        return [
            'id' => $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'created_by' => $this->created_by,
            'updated_at' => $this->updated_at?->toISOString(),
            'direct_user' => $directUser ? [
                'id' => $directUser->id,
                'name' => $directUser->name,
                'email' => $directUser->email,
            ] : null,
        ];
    }
}
