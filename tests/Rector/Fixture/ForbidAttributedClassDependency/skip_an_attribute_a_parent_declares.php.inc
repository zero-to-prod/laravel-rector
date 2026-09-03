<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\BaseEffect;
use ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail;

final class Inherited extends BaseEffect
{
    public function __invoke(): void
    {
        new SendsMail;
    }
}
