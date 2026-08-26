<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidKeywordUsageLeaveTodo;

function status(int $status): string
{
    $label = match ($status) {
        200 => 'ok',
        default => 'error',
    };

    return match ($label) {
        'ok' => 'success',
        default => 'failure',
    };
}

?>
-----
<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidKeywordUsageLeaveTodo;

function status(int $status): string
{
    // FIXME: replace forbidden keyword usage
    $label = match ($status) {
        200 => 'ok',
        default => 'error',
    };

    // FIXME: replace forbidden keyword usage
    return match ($label) {
        'ok' => 'success',
        default => 'failure',
    };
}

?>
