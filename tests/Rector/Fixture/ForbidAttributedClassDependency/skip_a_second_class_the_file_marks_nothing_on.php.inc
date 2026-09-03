<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;

#[Effect]
final class First
{
}

final class Second
{
    public function __invoke(): void
    {
        new \ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail;
    }
}
