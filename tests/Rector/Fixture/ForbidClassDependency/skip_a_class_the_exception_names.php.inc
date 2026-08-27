<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependency;

use ReflectionClass;
use ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy;

final class Registry
{
    public function legacy(): Legacy
    {
        return Legacy::make();
    }

    public function reflected(): ReflectionClass
    {
        return new ReflectionClass(self::class);
    }
}
