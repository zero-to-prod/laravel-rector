<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector\Source;

/** Stands in for a registry declaring what it holds as the cases of a backed enum. */
enum PluginRegistry: string
{
    case registered = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass\RegisteredPlugin';
    case child = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass\ChildPlugin';
    case status = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass\StatusPlugin';
    case annotated = 'ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClassLeaveTodo\RegisteredPlugin';
}
