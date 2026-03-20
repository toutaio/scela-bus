<?php

declare(strict_types=1);

use Touta\Scela\EventPayload;

// Scenario: wrapping an array payload preserves the data
it('wraps an array payload', function (): void {
    $payload = new EventPayload(['id' => 42]);

    expect($payload->value)->toBe(['id' => 42]);
});

// Scenario: wrapping a scalar payload preserves the value
it('wraps a scalar payload', function (): void {
    $payload = new EventPayload('hello');

    expect($payload->value)->toBe('hello');
});

// Scenario: wrapping null payload is allowed
it('wraps null payload', function (): void {
    $payload = new EventPayload(null);

    expect($payload->value)->toBeNull();
});
