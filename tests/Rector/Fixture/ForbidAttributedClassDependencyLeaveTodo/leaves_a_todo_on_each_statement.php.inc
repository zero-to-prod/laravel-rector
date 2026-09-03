<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependencyLeaveTodo;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;
use ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail;

#[Effect]
final class Host
{
    public function send(): SendsMail
    {
        return new SendsMail;
    }
}

?>
-----
<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependencyLeaveTodo;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Effect;
// TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependencyLeaveTodo\Host must not name ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail: both carry ZeroToProd\LaravelRector\Tests\Rector\Source\Effect
use ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail;

#[Effect]
final class Host
{
    // TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependencyLeaveTodo\Host must not name ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail: both carry ZeroToProd\LaravelRector\Tests\Rector\Source\Effect
    public function send(): SendsMail
    {
        // TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependencyLeaveTodo\Host must not name ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail: both carry ZeroToProd\LaravelRector\Tests\Rector\Source\Effect
        return new SendsMail;
    }
}

?>
