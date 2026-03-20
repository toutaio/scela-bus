<?php

declare(strict_types=1);

namespace Touta\Scela;

final readonly class EventPayload
{
    public function __construct(
        public mixed $value,
    ) {}
}
