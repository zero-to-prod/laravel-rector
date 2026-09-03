<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;

#[Effect]
final class Recursive
{
    public const string name = 'recursive';

    public static function make(): self
    {
        return new self;
    }

    public function named(): string
    {
        return self::name;
    }

    public function again(): \ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency\Recursive
    {
        return static::make();
    }
}
