<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;

#[Effect]
final class Marked
{
    public function attribute(): string
    {
        return Effect::class;
    }
}
