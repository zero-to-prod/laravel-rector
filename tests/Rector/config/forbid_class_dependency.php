<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\ForbidClassDependencyRector;

$fixture = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependency';
$source = 'ZeroToProd\LaravelRector\Tests\Rector\Source';

return RectorConfig::configure()
    ->withConfiguredRule(ForbidClassDependencyRector::class, [
        ForbidClassDependencyRector::DEPENDENCIES => [
            $fixture => [$source.'\Legacy', 'Reflection*'],
            $fixture.'\*' => [$source.'\Legacy'],
        ],
        ForbidClassDependencyRector::EXCEPT => [
            $fixture.'\Registry',
            $fixture.'\Exempt\*',
        ],
    ]);
