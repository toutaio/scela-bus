<?php

declare(strict_types=1);

namespace Touta\Scela;

final readonly class Message
{
    private TopicName $topic;
    private EventPayload $payload;

    /**
     * @param TopicName|string $topic
     * @param EventPayload|mixed $payload
     */
    public function __construct(
        TopicName|string $topic,
        mixed $payload = null,
    ) {
        $this->topic = $topic instanceof TopicName ? $topic : new TopicName($topic);
        $this->payload = $payload instanceof EventPayload ? $payload : new EventPayload($payload);
    }

    public function topic(): TopicName
    {
        return $this->topic;
    }

    public function payload(): EventPayload
    {
        return $this->payload;
    }
}
