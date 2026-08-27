<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\ForbidNamespaceDependencyRector;

$fixture = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo';

return RectorConfig::configure()
    ->withConfiguredRule(ForbidNamespaceDependencyRector::class, [
        ForbidNamespaceDependencyRector::DEPENDENCIES => [
            $fixture => [$fixture.'\*'],
        ],
        ForbidNamespaceDependencyRector::LEAVE_TODO => true,
    ]);
