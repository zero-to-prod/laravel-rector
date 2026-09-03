<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependencyLeaveTodo;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;

#[Effect]
final class Host
{
    // TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependencyLeaveTodo\Host must not name ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail: both carry ZeroToProd\LaravelRector\Tests\Rector\Source\Effect
    public function cached(): ?\ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail
    {
        return null;
    }
}
