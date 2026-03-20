<?php

declare(strict_types=1);

use Touta\Scela\EventPayload;
use Touta\Scela\Message;
use Touta\Scela\TopicName;

// Scenario: creating a message with branded types preserves both values
it('creates a message with topic and payload', function (): void {
    $message = new Message('user.created', ['id' => 42]);

    expect($message->topic())->toEqual(new TopicName('user.created'))
        ->and($message->payload())->toEqual(new EventPayload(['id' => 42]));
});

// Scenario: creating a message with empty payload wraps it as EventPayload
it('creates a message with empty payload', function (): void {
    $message = new Message('ping', []);

    expect($message->payload())->toEqual(new EventPayload([]));
});

// Scenario: creating a message with TopicName and EventPayload directly
it('accepts branded types directly', function (): void {
    $topic = new TopicName('order.shipped');
    $payload = new EventPayload(['orderId' => 99]);
    $message = new Message($topic, $payload);

    expect($message->topic())->toBe($topic)
        ->and($message->payload())->toBe($payload);
});

// Scenario: topic() returns a TopicName branded type
it('returns TopicName from topic()', function (): void {
    $message = new Message('test.topic', null);

    expect($message->topic())->toBeInstanceOf(TopicName::class);
});

// Scenario: payload() returns an EventPayload branded type
it('returns EventPayload from payload()', function (): void {
    $message = new Message('test.topic', ['data' => true]);

    expect($message->payload())->toBeInstanceOf(EventPayload::class);
});
