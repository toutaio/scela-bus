<?php

declare(strict_types=1);

use Touta\Aria\Runtime\Success;
use Touta\Scela\EventBus;
use Touta\Scela\Message;

it('delivers a message to a subscriber', function (): void {
    $bus = new EventBus();
    $received = [];

    $bus->subscribe('user.created', function (Message $message) use (&$received): void {
        $received[] = $message->payload();
    });

    $result = $bus->publish(new Message('user.created', ['id' => 1]));

    expect($result)->toBeInstanceOf(Success::class)
        ->and($received)->toBe([['id' => 1]]);
});

it('delivers to multiple subscribers', function (): void {
    $bus = new EventBus();
    $log = [];

    $bus->subscribe('order.placed', function (Message $message) use (&$log): void {
        $log[] = 'listener-1';
    });

    $bus->subscribe('order.placed', function (Message $message) use (&$log): void {
        $log[] = 'listener-2';
    });

    $bus->publish(new Message('order.placed', []));

    expect($log)->toBe(['listener-1', 'listener-2']);
});

it('does not deliver to unrelated topic subscribers', function (): void {
    $bus = new EventBus();
    $called = false;

    $bus->subscribe('user.created', function (Message $message) use (&$called): void {
        $called = true;
    });

    $bus->publish(new Message('order.placed', []));

    expect($called)->toBeFalse();
});

it('returns success when no subscribers exist for topic', function (): void {
    $bus = new EventBus();

    $result = $bus->publish(new Message('unknown.topic', []));

    expect($result)->toBeInstanceOf(Success::class);
});

it('propagates subscriber exceptions as failure', function (): void {
    $bus = new EventBus();

    $bus->subscribe('fail.topic', function (Message $message): void {
        throw new RuntimeException('handler error');
    });

    $result = $bus->publish(new Message('fail.topic', []));

    expect($result->isFailure())->toBeTrue();
});
