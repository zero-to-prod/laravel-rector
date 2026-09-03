<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;
use ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail;

#[Effect]
final class ChargeCard
{
    public function __invoke(): void
    {
        new SendsMail;
    }
}
