<?php

declare(strict_types=1);

namespace Touta\Scela;

final readonly class TopicName implements \Stringable
{
    public function __construct(
        public string $value,
    ) {}

    public function __toString(): string
    {
        return $this->value;
    }
}
