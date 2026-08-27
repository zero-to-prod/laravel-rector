<?php

declare(strict_types=1);

use Rector\Exception\Configuration\InvalidConfigurationException;
use ZeroToProd\LaravelRector\Rector\ForbidClassDependencyRector;

it('refuses directions that are not an array', function (): void {
    expect(fn () => new ForbidClassDependencyRector()->configure([
        ForbidClassDependencyRector::DEPENDENCIES => 'App\Plugins',
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "dependencies" configuration must be an array.',
    );
});

it('refuses a direction that does not name the classes it forbids', function (): void {
    expect(fn () => new ForbidClassDependencyRector()->configure([
        ForbidClassDependencyRector::DEPENDENCIES => ['App\Plugins' => 'Reflection*'],
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "dependencies" configuration must be a list of namespaces, keyed by the namespace forbidden them.',
    );
});

it('accepts a direction naming the classes it forbids, and exceptions it is given', function (): void {
    expect(fn () => new ForbidClassDependencyRector()->configure([
        ForbidClassDependencyRector::DEPENDENCIES => ['App\Plugins\*' => ['Reflection*']],
        ForbidClassDependencyRector::EXCEPT => ['App\Plugins\RouteTags'],
    ]))->not->toThrow(InvalidConfigurationException::class);
});
