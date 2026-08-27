<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClassLeaveTodo;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Registered;

final class ForgottenPlugin implements Registered
{
}

?>
-----
<?php

namespace ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClassLeaveTodo;

use ZeroToProd\LaravelRector\Tests\Rector\Source\Registered;

// TODO: ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClassLeaveTodo\ForgottenPlugin is not registered on ZeroToProd\LaravelRector\Tests\Rector\Source\PluginRegistry
final class ForgottenPlugin implements Registered
{
}

?>
