<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Rainwaves\LaraMessenger\Domain\Chat\Contracts\ChatServiceContract;
use Rainwaves\LaraMessenger\Domain\Chat\DTO\CreateGroupConversationData;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Requests\CreateDirectRequest;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Requests\CreateGroupRequest;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Requests\MarkReadRequest;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Resources\ConversationResource;

readonly class ConversationController
{
    public function __construct(private ChatServiceContract $chat) {}

    public function direct(CreateDirectRequest $request): JsonResponse
    {
        $conversation = $this->chat->getOrCreateDirectConversation(
            $request->user()->id,
            (int) $request->validated('user_id')
        );

        return response()->json(['conversation' => new ConversationResource($conversation)]);
    }

    public function group(CreateGroupRequest $request): JsonResponse
    {
        $data = $request->validated();

        $conversation = $this->chat->createGroupConversation(
            $request->user()->id,
            new CreateGroupConversationData($data['name'], $data['user_ids'] ?? [])
        );

        return response()->json(['conversation' => new ConversationResource($conversation)]);
    }

    public function markRead(MarkReadRequest $request, int $conversationId): JsonResponse
    {
        $this->chat->markRead($request->user()->id, $conversationId);

        return response()->json(['ok' => true]);
    }
}
