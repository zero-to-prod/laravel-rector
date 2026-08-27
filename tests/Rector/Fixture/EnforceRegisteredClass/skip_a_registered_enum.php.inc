<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Registered;

enum StatusPlugin: string implements Registered
{
    case ok = 'ok';
}
