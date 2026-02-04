<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Rainwaves\LaraMessenger\Domain\Chat\Contracts\ChatServiceContract;
use Rainwaves\LaraMessenger\Domain\Chat\DTO\SendMessageData;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Requests\SendFileRequest;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Requests\SendMessageRequest;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Resources\MessageResource;

readonly class MessageController
{
    public function __construct(private ChatServiceContract $chat) {}

    public function index(Request $request, int $conversationId): JsonResponse
    {
        $messages = $this->chat->getMessages($request->user()->id, $conversationId);

        return response()->json([
            'messages' => MessageResource::collection($messages->items()),
            'meta' => [
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
                'per_page' => $messages->perPage(),
                'total' => $messages->total(),
            ],
        ]);
    }

    public function store(SendMessageRequest $request, int $conversationId): JsonResponse
    {
        $data = $request->validated();

        $msg = $this->chat->sendMessage(
            $request->user()->id,
            new SendMessageData($conversationId, $data['body'], $data['type'] ?? 'text')
        );

        return response()->json(['message' => new MessageResource($msg)]);
    }

    public function storeFile(SendFileRequest $request, int $conversationId): JsonResponse
    {
        $file = $request->file('file');

        $path = $file->store('chat', ['disk' => 'public']);
        $meta = [
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'url' => Storage::disk('public')->url($path),
            'size' => $file->getSize(),
            'mime' => $file->getClientMimeType(),
        ];

        $msg = $this->chat->sendMessage(
            $request->user()->id,
            new SendMessageData($conversationId, json_encode($meta), 'file')
        );

        return response()->json(['message' => new MessageResource($msg)]);
    }
}
