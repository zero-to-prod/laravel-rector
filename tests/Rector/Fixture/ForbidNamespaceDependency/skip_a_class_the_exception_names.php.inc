<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency\AdminLink\Plugin;
use ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy;

final class Registry
{
    public function plugin(): Plugin
    {
        return new Plugin(Legacy::make());
    }
}
