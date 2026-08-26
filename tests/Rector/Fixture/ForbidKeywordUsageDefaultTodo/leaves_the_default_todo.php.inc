<?php

function paid(string $status): bool
{
    return match ($status) {
        'paid' => true,
        default => false,
    };
}

?>
-----
<?php

function paid(string $status): bool
{
    // TODO: do not use PHP keyword match
    return match ($status) {
        'paid' => true,
        default => false,
    };
}

?>
