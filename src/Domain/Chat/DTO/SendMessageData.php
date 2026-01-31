<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\DTO;

readonly class SendMessageData
{
    public function __construct(
        public int    $conversationId,
        public string $body,
        public string $type = 'text',
    ) {}
}
