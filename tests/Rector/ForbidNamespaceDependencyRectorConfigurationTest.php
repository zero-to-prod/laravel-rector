<?php

declare(strict_types=1);

use Rector\Exception\Configuration\InvalidConfigurationException;
use ZeroToProd\LaravelRector\Rector\ForbidNamespaceDependencyRector;

it('refuses directions that are not an array', function (): void {
    expect(fn () => new ForbidNamespaceDependencyRector()->configure([
        ForbidNamespaceDependencyRector::DEPENDENCIES => 'App\Domain',
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "dependencies" configuration must be an array.',
    );
});

it('refuses a direction that does not name the namespaces it forbids', function (): void {
    expect(fn () => new ForbidNamespaceDependencyRector()->configure([
        ForbidNamespaceDependencyRector::DEPENDENCIES => ['App\Domain' => 'App\Http'],
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "dependencies" configuration must be a list of namespaces, keyed by the namespace forbidden them.',
    );
});

it('accepts a direction naming the namespaces it forbids, and exceptions it is given', function (): void {
    expect(fn () => new ForbidNamespaceDependencyRector()->configure([
        ForbidNamespaceDependencyRector::DEPENDENCIES => ['App\Domain\*' => ['\App\Http\*']],
        ForbidNamespaceDependencyRector::EXCEPT => ['App\Domain\Registry'],
    ]))->not->toThrow(InvalidConfigurationException::class);
});
