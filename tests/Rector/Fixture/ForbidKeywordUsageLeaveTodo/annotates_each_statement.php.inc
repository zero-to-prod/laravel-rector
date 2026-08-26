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
    // TODO: do not use PHP keyword match
    $label = match ($status) {
        200 => 'ok',
        default => 'error',
    };

    // TODO: do not use PHP keyword match
    return match ($label) {
        'ok' => 'success',
        default => 'failure',
    };
}

?>
