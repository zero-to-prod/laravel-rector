<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\ForbidClassDependencyRector;

$fixture = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo';

return RectorConfig::configure()
    ->withConfiguredRule(ForbidClassDependencyRector::class, [
        ForbidClassDependencyRector::DEPENDENCIES => [
            $fixture => [$fixture.'\AdminLink\Plugin'],
        ],
        ForbidClassDependencyRector::LEAVE_TODO => true,
    ]);
