<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependency;

use ReflectionClass;

final class Inspector
{
    public function inspect(): ReflectionClass
    {
        return new ReflectionClass(self::class);
    }
}
