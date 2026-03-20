<?php

declare(strict_types=1);

use Touta\Scela\MessagingError;

// Scenario: creating an error with code and message
it('creates an error with code and message', function (): void {
    $error = new MessagingError(MessagingError::HANDLER_FAILED, 'handler blew up');

    expect($error->code)->toBe('MESSAGING.HANDLER_FAILED')
        ->and($error->message)->toBe('handler blew up')
        ->and($error->context)->toBe([]);
});

// Scenario: creating an error with context data
it('accepts optional context', function (): void {
    $error = new MessagingError(
        MessagingError::NO_SUBSCRIBERS,
        'no one listening',
        ['topic' => 'user.created'],
    );

    expect($error->context)->toBe(['topic' => 'user.created']);
});

// Scenario: withMessage returns a new instance with updated message
it('returns a new instance via withMessage', function (): void {
    $original = new MessagingError(MessagingError::INVALID_TOPIC, 'bad topic');
    $updated = $original->withMessage('really bad topic');

    expect($updated->message)->toBe('really bad topic')
        ->and($updated->code)->toBe(MessagingError::INVALID_TOPIC)
        ->and($original->message)->toBe('bad topic');
});

// Scenario: withContext merges new context into existing context
it('merges context via withContext', function (): void {
    $original = new MessagingError(MessagingError::HANDLER_FAILED, 'fail', ['a' => 1]);
    $updated = $original->withContext(['b' => 2]);

    expect($updated->context)->toBe(['a' => 1, 'b' => 2])
        ->and($original->context)->toBe(['a' => 1]);
});

// Scenario: error constants have correct domain-prefixed values
it('has correct error code constants', function (): void {
    expect(MessagingError::NO_SUBSCRIBERS)->toBe('MESSAGING.NO_SUBSCRIBERS')
        ->and(MessagingError::HANDLER_FAILED)->toBe('MESSAGING.HANDLER_FAILED')
        ->and(MessagingError::INVALID_TOPIC)->toBe('MESSAGING.INVALID_TOPIC');
});
