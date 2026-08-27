<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\EnforceRegisteredClassRector;
use ZeroToProd\LaravelRector\Tests\Rector\Source\PluginRegistry;
use ZeroToProd\LaravelRector\Tests\Rector\Source\Registered;

return RectorConfig::configure()
    ->withConfiguredRule(EnforceRegisteredClassRector::class, [
        EnforceRegisteredClassRector::REGISTRIES => [
            [
                EnforceRegisteredClassRector::REGISTRY => PluginRegistry::class,
                EnforceRegisteredClassRector::IMPLEMENTS => Registered::class,
            ],
        ],
        EnforceRegisteredClassRector::LEAVE_TODO => true,
    ]);
