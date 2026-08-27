<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency\Sub;

final class Order
{
    public function make(): mixed
    {
        return \ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy::make();
    }
}
