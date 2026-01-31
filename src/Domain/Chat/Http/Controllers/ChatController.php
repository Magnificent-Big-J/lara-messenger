<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Rainwaves\LaraMessenger\Domain\Chat\Contracts\ChatServiceContract;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Requests\ChatIndexRequest;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Resources\ChatSidebarResource;

readonly class ChatController
{
    public function __construct(private ChatServiceContract $chat) {}

    public function sidebar(ChatIndexRequest $request): JsonResponse
    {
        $payload = $this->chat->getSidebar($request->user()->id, $request->validated('q') ?? null);

        return response()->json(new ChatSidebarResource($payload));
    }
}
