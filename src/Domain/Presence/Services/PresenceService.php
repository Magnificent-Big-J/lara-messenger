<?php

namespace Rainwaves\LaraMessenger\Domain\Presence\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class PresenceService
{
    public function getStatus(int $userId): array
    {
        $data = $this->read($userId);

        return [
            'user_id' => $userId,
            'status' => $data['status'] ?? $this->defaultStatus(),
            'updated_at' => $data['updated_at'] ?? null,
            'last_seen_at' => $data['last_seen_at'] ?? null,
        ];
    }

    /**
     * @param array<int> $userIds
     * @return array<int, array>
     */
    public function getMany(array $userIds): array
    {
        $out = [];

        foreach ($userIds as $uid) {
            $out[(int) $uid] = $this->getStatus((int) $uid);
        }

        return $out;
    }

    public function setStatus(int $userId, string $status): array
    {
        $status = $this->normalizeStatus($status);
        $now = Carbon::now()->toIso8601String();

        $data = [
            'status' => $status,
            'updated_at' => $now,
            'last_seen_at' => $now,
        ];

        $this->write($userId, $data);

        return $this->getStatus($userId);
    }

    public function touch(int $userId): array
    {
        $data = $this->read($userId);
        $now = Carbon::now()->toIso8601String();

        $data['last_seen_at'] = $now;
        if (!isset($data['status'])) {
            $data['status'] = $this->defaultStatus();
            $data['updated_at'] = $now;
        }

        $this->write($userId, $data);

        return $this->getStatus($userId);
    }

    private function read(int $userId): array
    {
        return Cache::get($this->key($userId), []);
    }

    private function write(int $userId, array $data): void
    {
        Cache::put($this->key($userId), $data, now()->addMinutes($this->ttlMinutes()));
    }

    private function key(int $userId): string
    {
        return $this->cachePrefix().$userId;
    }

    private function cachePrefix(): string
    {
        return (string) config('messengerx.presence.cache_prefix', 'messengerx:presence:');
    }

    private function ttlMinutes(): int
    {
        return (int) config('messengerx.presence.ttl_minutes', 60 * 24 * 7);
    }

    private function defaultStatus(): string
    {
        return (string) config('messengerx.presence.default_status', 'online');
    }

    private function allowedStatuses(): array
    {
        return (array) config('messengerx.presence.allowed_statuses', ['online', 'away', 'busy', 'offline']);
    }

    private function normalizeStatus(string $status): string
    {
        $status = strtolower(trim($status));

        return in_array($status, $this->allowedStatuses(), true)
            ? $status
            : $this->defaultStatus();
    }
}
