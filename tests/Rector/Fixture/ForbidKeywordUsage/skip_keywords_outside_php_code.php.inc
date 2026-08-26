<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidKeywordUsage;

// A switch and a match in a comment are not PHP constructs.
final class Keywords
{
    public const string DESCRIPTION = 'switch and match';

    public function description(): string
    {
        return <<<'TEXT'
            switch and match
            TEXT;
    }
}
