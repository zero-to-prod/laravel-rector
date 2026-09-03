<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail;

final class Plain
{
    public function __invoke(SendsMail $SendsMail): void
    {
        new SendsMail;
    }
}
