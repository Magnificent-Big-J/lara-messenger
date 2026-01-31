<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\DTO;

readonly class CreateGroupConversationData
{
    /** @param int[] $userIds */
    public function __construct(
        public string $name,
        public array  $userIds = [],
    ) {}
}
