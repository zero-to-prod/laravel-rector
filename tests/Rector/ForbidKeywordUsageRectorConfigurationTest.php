<?php

declare(strict_types=1);

use Rector\Exception\Configuration\InvalidConfigurationException;
use ZeroToProd\LaravelRector\Rector\ForbidKeywordUsageRector;

it('refuses a configured word PHP does not reserve as a keyword', function (): void {
    expect(fn () => new ForbidKeywordUsageRector()->configure([
        ForbidKeywordUsageRector::KEYWORDS => ['swich'],
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The word "swich" is not a supported PHP keyword.',
    );
});

it('accepts configured keywords without regard to casing or surrounding whitespace', function (): void {
    expect(fn () => new ForbidKeywordUsageRector()->configure([
        ForbidKeywordUsageRector::KEYWORDS => [' SWITCH ', 'Match'],
    ]))->not->toThrow(InvalidConfigurationException::class);
});

it('refuses a non-string todo comment', function (): void {
    expect(fn () => new ForbidKeywordUsageRector()->configure([
        ForbidKeywordUsageRector::TODO_COMMENT => true,
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "todo_comment" configuration must be a string.',
    );
});
