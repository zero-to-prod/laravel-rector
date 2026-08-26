<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidKeywordUsageLeaveTodo;

function status(int $status): string
{
    return match ($status) {
        200 => 'ok',
        default => 'error',
    };
}

?>
-----
<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidKeywordUsageLeaveTodo;

function status(int $status): string
{
    // FIXME: replace forbidden keyword usage
    return match ($status) {
        200 => 'ok',
        default => 'error',
    };
}

?>
