<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Violation\ForbidKeywordUsage;

function status(int $status): string
{
    return MATCH ($status) {
        200 => 'ok',
        default => 'error',
    };
}
