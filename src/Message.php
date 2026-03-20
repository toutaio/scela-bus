<?php

declare(strict_types=1);

namespace Touta\Scela;

final readonly class Message
{
    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        private string $topic,
        private array $payload,
    ) {}

    public function topic(): string
    {
        return $this->topic;
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return $this->payload;
    }
}
