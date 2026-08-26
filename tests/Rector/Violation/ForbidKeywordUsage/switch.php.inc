<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Violation\ForbidKeywordUsage;

function status(int $status): string
{
    SWITCH ($status) {
        case 200:
            return 'ok';
        default:
            return 'error';
    }
}
