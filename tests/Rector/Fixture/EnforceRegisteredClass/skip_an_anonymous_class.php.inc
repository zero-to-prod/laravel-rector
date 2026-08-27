<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Registered;

final class Factory
{
    public function make(): Registered
    {
        return new class implements Registered {};
    }
}
