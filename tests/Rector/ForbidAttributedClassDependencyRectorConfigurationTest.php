<?php

declare(strict_types=1);

use Rector\Exception\Configuration\InvalidConfigurationException;
use ZeroToProd\LaravelRector\Rector\ForbidAttributedClassDependencyRector;
use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;

/** The reflection the constructor takes plays no part in how the configuration is read. */
function forbidAttributedClassDependencyRector(): ForbidAttributedClassDependencyRector
{
    return new ReflectionClass(ForbidAttributedClassDependencyRector::class)->newInstanceWithoutConstructor();
}

it('refuses attributes that are not an array', function (): void {
    expect(fn () => forbidAttributedClassDependencyRector()->configure([
        ForbidAttributedClassDependencyRector::ATTRIBUTES => Effect::class,
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "attributes" configuration must be an array.',
    );
});

it('refuses a configuration naming no attribute', function (): void {
    expect(fn () => forbidAttributedClassDependencyRector()->configure([]))->toThrow(
        InvalidConfigurationException::class,
        'The "attributes" configuration must name at least one attribute a class is held flat by.',
    );
});

it('accepts the attributes it is given', function (): void {
    expect(fn () => forbidAttributedClassDependencyRector()->configure([
        ForbidAttributedClassDependencyRector::ATTRIBUTES => [Effect::class],
    ]))->not->toThrow(InvalidConfigurationException::class);
});
