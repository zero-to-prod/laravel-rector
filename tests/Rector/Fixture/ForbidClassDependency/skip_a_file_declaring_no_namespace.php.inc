<?php

use ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy;

final class GlobalOrder
{
    public function make(): Legacy
    {
        return Legacy::make();
    }
}
