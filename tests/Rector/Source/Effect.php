<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector\Source;

use Attribute;

/** Stands in for the attribute marking a class that performs exactly one side effect. */
#[Attribute(Attribute::TARGET_CLASS)]
final class Effect {}
