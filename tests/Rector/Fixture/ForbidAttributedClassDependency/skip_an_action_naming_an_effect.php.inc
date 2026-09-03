<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Action;
use ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail;

#[Action]
final class Orchestrate
{
    public function __invoke(SendsMail $SendsMail): void
    {
        new SendsMail;
    }
}
