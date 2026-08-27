<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector\Source;

/** Stands in for a registry declaring what it holds as constants and property defaults. */
class ToolRegistry
{
    public const int limit = 5;

    /** @var array<string, list<string>> */
    public const array tools = [
        'archive' => ['ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass\ArchiveTool'],
    ];

    /** @var list<string> */
    protected array $handlers = ['ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass\HandlerTool'];
}
