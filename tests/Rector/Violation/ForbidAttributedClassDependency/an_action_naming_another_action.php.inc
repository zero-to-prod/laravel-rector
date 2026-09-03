<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Action;

#[Action]
final class PlaceOrder
{
    public function delegate(\ZeroToProd\LaravelRector\Tests\Rector\Source\PlacesOrder $PlacesOrder): void
    {
    }
}
