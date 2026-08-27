<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency;

use DateTimeImmutable;

final class Neighbour
{
    public function issued(Registry $Registry): string
    {
        return sprintf('%s', new DateTimeImmutable('2026-01-01')->format('Y'));
    }
}
