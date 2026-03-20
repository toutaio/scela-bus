<?php

declare(strict_types=1);

namespace Touta\Scela;

use Touta\Aria\Runtime\Failure;
use Touta\Aria\Runtime\Result;
use Touta\Aria\Runtime\Success;

final class EventBus
{
    /** @var array<string, list<callable(Message): void>> */
    private array $subscribers = [];

    /**
     * @param callable(Message): void $handler
     */
    public function subscribe(TopicName $topic, callable $handler): void
    {
        $this->subscribers[$topic->value] ??= [];
        $this->subscribers[$topic->value][] = $handler;
    }

    /**
     * @return Success<bool>|Failure<MessagingError>
     */
    public function publish(Message $message): Result
    {
        $handlers = $this->subscribers[$message->topic()->value] ?? [];

        foreach ($handlers as $handler) {
            try {
                $handler($message);
            } catch (\Throwable $e) {
                return Failure::from(new MessagingError(
                    MessagingError::HANDLER_FAILED,
                    "Subscriber failed for topic \"{$message->topic()->value}\": {$e->getMessage()}",
                    ['topic' => $message->topic()->value, 'exception' => $e::class],
                ));
            }
        }

        return Success::of(true);
    }
}
