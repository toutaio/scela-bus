<?php

declare(strict_types=1);

use Touta\Scela\Message;

it('creates a message with topic and payload', function (): void {
    $message = new Message('user.created', ['id' => 42]);

    expect($message->topic())->toBe('user.created')
        ->and($message->payload())->toBe(['id' => 42]);
});

it('creates a message with empty payload', function (): void {
    $message = new Message('ping', []);

    expect($message->payload())->toBe([]);
});
