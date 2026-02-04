<?php

namespace Rainwaves\LaraMessenger\Domain\Presence\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rainwaves\LaraMessenger\Domain\Presence\Events\UserStatusUpdated;
use Rainwaves\LaraMessenger\Domain\Presence\Http\Requests\SetStatusRequest;
use Rainwaves\LaraMessenger\Domain\Presence\Services\PresenceService;

readonly class PresenceController
{
    public function __construct(private PresenceService $presence) {}

    public function statuses(Request $request): JsonResponse
    {
        $ids = $this->parseIds($request->query('ids'));

        return response()->json([
            'data' => $this->presence->getMany($ids),
        ]);
    }

    public function setStatus(SetStatusRequest $request): JsonResponse
    {
        $userId = (int) $request->user()->id;
        $status = (string) $request->validated('status');

        $payload = $this->presence->setStatus($userId, $status);

        event(new UserStatusUpdated(
            $userId,
            $payload['status'],
            $payload['updated_at'] ?? null,
            $payload['last_seen_at'] ?? null
        ));

        return response()->json(['data' => $payload]);
    }

    public function ping(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;
        $payload = $this->presence->touch($userId);

        return response()->json(['data' => $payload]);
    }

    /**
     * @return array<int>
     */
    private function parseIds(mixed $ids): array
    {
        if (is_string($ids)) {
            $ids = array_filter(array_map('trim', explode(',', $ids)));
        }

        if (! is_array($ids)) {
            return [];
        }

        return array_values(array_unique(array_map('intval', $ids)));
    }
}
