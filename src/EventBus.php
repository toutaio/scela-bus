<?php

declare(strict_types=1);

namespace Touta\Scela;

use Touta\Aria\Runtime\Failure;
use Touta\Aria\Runtime\Result;
use Touta\Aria\Runtime\StructuredFailure;
use Touta\Aria\Runtime\Success;

final class EventBus
{
    /** @var array<string, list<callable(Message): void>> */
    private array $subscribers = [];

    /**
     * @param callable(Message): void $handler
     */
    public function subscribe(string $topic, callable $handler): void
    {
        $this->subscribers[$topic] ??= [];
        $this->subscribers[$topic][] = $handler;
    }

    /**
     * @return Success<bool>|Failure<StructuredFailure>
     */
    public function publish(Message $message): Result
    {
        $handlers = $this->subscribers[$message->topic()] ?? [];

        foreach ($handlers as $handler) {
            try {
                $handler($message);
            } catch (\Throwable $e) {
                return Failure::from(new StructuredFailure(
                    'HANDLER_ERROR',
                    "Subscriber failed for topic \"{$message->topic()}\": {$e->getMessage()}",
                    ['topic' => $message->topic(), 'exception' => $e::class],
                ));
            }
        }

        return Success::of(true);
    }
}
