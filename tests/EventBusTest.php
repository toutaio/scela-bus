<?php

declare(strict_types=1);

use Touta\Aria\Runtime\Failure;
use Touta\Aria\Runtime\Success;
use Touta\Scela\EventBus;
use Touta\Scela\Message;
use Touta\Scela\MessagingError;
use Touta\Scela\TopicName;

// Scenario: a single subscriber receives the published message (FORK with one branch)
it('delivers a message to a subscriber', function (): void {
    $bus = new EventBus();
    $received = [];

    $bus->subscribe(new TopicName('user.created'), function (Message $message) use (&$received): void {
        $received[] = $message->payload()->value;
    });

    $result = $bus->publish(new Message('user.created', ['id' => 1]));

    expect($result)->toBeInstanceOf(Success::class)
        ->and($received)->toBe([['id' => 1]]);
});

// Scenario: multiple subscribers all receive the same message (FORK fan-out)
it('delivers to multiple subscribers', function (): void {
    $bus = new EventBus();
    $log = [];

    $bus->subscribe(new TopicName('order.placed'), function (Message $message) use (&$log): void {
        $log[] = 'listener-1';
    });

    $bus->subscribe(new TopicName('order.placed'), function (Message $message) use (&$log): void {
        $log[] = 'listener-2';
    });

    $bus->publish(new Message('order.placed', []));

    expect($log)->toBe(['listener-1', 'listener-2']);
});

// Scenario: subscriber on a different topic is not invoked (OBSERVE isolation)
it('does not deliver to unrelated topic subscribers', function (): void {
    $bus = new EventBus();
    $called = false;

    $bus->subscribe(new TopicName('user.created'), function (Message $message) use (&$called): void {
        $called = true;
    });

    $bus->publish(new Message('order.placed', []));

    expect($called)->toBeFalse();
});

// Scenario: publishing to a topic with no subscribers still succeeds
it('returns success when no subscribers exist for topic', function (): void {
    $bus = new EventBus();

    $result = $bus->publish(new Message('unknown.topic', []));

    expect($result)->toBeInstanceOf(Success::class);
});

// Scenario: subscriber exception is caught and returned as MessagingError
it('propagates subscriber exceptions as MessagingError failure', function (): void {
    $bus = new EventBus();

    $bus->subscribe(new TopicName('fail.topic'), function (Message $message): void {
        throw new RuntimeException('handler error');
    });

    $result = $bus->publish(new Message('fail.topic', []));

    expect($result)->toBeInstanceOf(Failure::class)
        ->and($result->error())->toBeInstanceOf(MessagingError::class)
        ->and($result->error()->code)->toBe(MessagingError::HANDLER_FAILED);
});
