<?php

declare(strict_types=1);

namespace Touta\Scela;

final readonly class MessagingError
{
    public const NO_SUBSCRIBERS = 'MESSAGING.NO_SUBSCRIBERS';
    public const HANDLER_FAILED = 'MESSAGING.HANDLER_FAILED';
    public const INVALID_TOPIC = 'MESSAGING.INVALID_TOPIC';

    public function __construct(
        public string $code,
        public string $message,
        /** @var array<string, mixed> */
        public array $context = [],
    ) {}

    public function withMessage(string $message): self
    {
        return new self($this->code, $message, $this->context);
    }

    /** @param array<string, mixed> $context */
    public function withContext(array $context): self
    {
        return new self($this->code, $this->message, array_merge($this->context, $context));
    }
}
