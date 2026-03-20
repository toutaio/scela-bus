<?php

declare(strict_types=1);

use Touta\Scela\TopicName;

// Scenario: wrapping a valid topic string preserves the value
it('wraps a topic string', function (): void {
    $topic = new TopicName('user.created');

    expect($topic->value)->toBe('user.created');
});

// Scenario: converting branded type back to string returns original value
it('converts to string', function (): void {
    $topic = new TopicName('order.placed');

    expect((string) $topic)->toBe('order.placed');
});

// Scenario: two TopicName instances with same value are equal
it('compares equal when same value', function (): void {
    $a = new TopicName('user.created');
    $b = new TopicName('user.created');

    expect($a)->toEqual($b);
});
