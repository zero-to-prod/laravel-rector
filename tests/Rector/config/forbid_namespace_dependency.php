<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\ForbidNamespaceDependencyRector;

$fixture = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency';
$source = 'ZeroToProd\LaravelRector\Tests\Rector\Source';

return RectorConfig::configure()
    ->withConfiguredRule(ForbidNamespaceDependencyRector::class, [
        ForbidNamespaceDependencyRector::DEPENDENCIES => [
            $fixture => [$fixture.'\*', $source],
            $fixture.'\*' => [$source],
        ],
        ForbidNamespaceDependencyRector::EXCEPT => [
            $fixture.'\Registry',
            $fixture.'\Exempt\*',
        ],
    ]);
