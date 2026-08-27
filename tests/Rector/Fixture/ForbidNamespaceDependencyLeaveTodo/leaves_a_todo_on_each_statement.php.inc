<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo;

use ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo\AdminLink\Plugin;

final class Host
{
    public function plugin(): Plugin
    {
        return new Plugin;
    }
}

?>
-----
<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo;

// TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo must not name ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo\AdminLink\Plugin
use ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo\AdminLink\Plugin;

final class Host
{
    // TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo must not name ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo\AdminLink\Plugin
    public function plugin(): Plugin
    {
        // TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo must not name ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependencyLeaveTodo\AdminLink\Plugin
        return new Plugin;
    }
}

?>
