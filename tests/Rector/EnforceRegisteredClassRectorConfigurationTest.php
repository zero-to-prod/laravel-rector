<?php

declare(strict_types=1);

use Rector\Exception\Configuration\InvalidConfigurationException;
use ZeroToProd\LaravelRector\Rector\EnforceRegisteredClassRector;
use ZeroToProd\LaravelRector\Tests\Rector\Source\PluginRegistry;
use ZeroToProd\LaravelRector\Tests\Rector\Source\Registered;

it('refuses registries that are not an array', function (): void {
    expect(fn () => new EnforceRegisteredClassRector()->configure([
        EnforceRegisteredClassRector::REGISTRIES => PluginRegistry::class,
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "registries" configuration must be an array.',
    );
});

it('refuses an entry naming no class registration is declared on', function (): void {
    expect(fn () => new EnforceRegisteredClassRector()->configure([
        EnforceRegisteredClassRector::REGISTRIES => [
            [EnforceRegisteredClassRector::IMPLEMENTS => Registered::class],
        ],
    ]))->toThrow(
        InvalidConfigurationException::class,
        'Every "registries" entry must name the class registration is declared on, with "registry".',
    );
});

it('refuses an entry naming a registry that does not exist', function (): void {
    expect(fn () => new EnforceRegisteredClassRector()->configure([
        EnforceRegisteredClassRector::REGISTRIES => [
            [EnforceRegisteredClassRector::REGISTRY => 'App\Plugins\NoSuchRegistry'],
        ],
    ]))->toThrow(
        InvalidConfigurationException::class,
        'Every "registries" entry must name the class registration is declared on, with "registry".',
    );
});

it('refuses an entry naming nothing it registers', function (): void {
    expect(fn () => new EnforceRegisteredClassRector()->configure([
        EnforceRegisteredClassRector::REGISTRIES => [
            [EnforceRegisteredClassRector::REGISTRY => PluginRegistry::class],
        ],
    ]))->toThrow(
        InvalidConfigurationException::class,
        'The "registries" entry for '.PluginRegistry::class.' must name what it registers, with "implements", "namespace" or "suffix".',
    );
});

it('accepts an entry naming a registry and what it registers', function (): void {
    expect(fn () => new EnforceRegisteredClassRector()->configure([
        EnforceRegisteredClassRector::REGISTRIES => [
            [
                EnforceRegisteredClassRector::REGISTRY => PluginRegistry::class,
                EnforceRegisteredClassRector::SUFFIX => 'Plugin',
            ],
        ],
    ]))->not->toThrow(InvalidConfigurationException::class);
});
