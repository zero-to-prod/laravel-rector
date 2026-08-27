<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency\Exempt;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy;

final class Thing
{
    public function make(): Legacy
    {
        return Legacy::make();
    }
}
