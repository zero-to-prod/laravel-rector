<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo;

use ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo\AdminLink\Plugin;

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

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo;

// TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo must not name ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo\AdminLink\Plugin
use ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo\AdminLink\Plugin;

final class Host
{
    // TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo must not name ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo\AdminLink\Plugin
    public function plugin(): Plugin
    {
        // TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo must not name ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependencyLeaveTodo\AdminLink\Plugin
        return new Plugin;
    }
}

?>
