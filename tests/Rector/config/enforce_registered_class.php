<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\EnforceRegisteredClassRector;
use ZeroToProd\LaravelRector\Tests\Rector\Source\BasePlugin;
use ZeroToProd\LaravelRector\Tests\Rector\Source\PluginRegistry;
use ZeroToProd\LaravelRector\Tests\Rector\Source\Registered;
use ZeroToProd\LaravelRector\Tests\Rector\Source\ToolRegistry;

return RectorConfig::configure()
    ->withConfiguredRule(EnforceRegisteredClassRector::class, [
        EnforceRegisteredClassRector::REGISTRIES => [
            [
                EnforceRegisteredClassRector::REGISTRY => PluginRegistry::class,
                EnforceRegisteredClassRector::IMPLEMENTS => Registered::class,
                EnforceRegisteredClassRector::NAMESPACE => 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass',
            ],
            [
                EnforceRegisteredClassRector::REGISTRY => PluginRegistry::class,
                EnforceRegisteredClassRector::IMPLEMENTS => BasePlugin::class,
            ],
            [
                EnforceRegisteredClassRector::REGISTRY => ToolRegistry::class,
                EnforceRegisteredClassRector::SUFFIX => 'Tool',
            ],
        ],
    ]);
