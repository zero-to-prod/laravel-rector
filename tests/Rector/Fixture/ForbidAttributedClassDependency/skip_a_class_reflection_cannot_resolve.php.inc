<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;
use ZeroToProd\LaravelRector\Tests\Rector\Source\Nowhere;

#[Effect]
final class Unresolvable
{
    public function __invoke(): void
    {
        new Nowhere;
    }
}
