<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyElsewhere;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy;

final class Free
{
    public function make(): Legacy
    {
        return Legacy::make();
    }
}
