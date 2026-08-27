<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency\AdminLink\Plugin;

final class Host
{
    public function plugin(): Plugin
    {
        return new Plugin;
    }
}
