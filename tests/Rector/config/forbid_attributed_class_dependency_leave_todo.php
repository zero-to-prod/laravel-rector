<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use ZeroToProd\LaravelRector\Rector\ForbidAttributedClassDependencyRector;

$source = 'ZeroToProd\LaravelRector\Tests\Rector\Source';

return RectorConfig::configure()
    ->withConfiguredRule(ForbidAttributedClassDependencyRector::class, [
        ForbidAttributedClassDependencyRector::ATTRIBUTES => [$source.'\Effect'],
        ForbidAttributedClassDependencyRector::LEAVE_TODO => true,
    ]);
