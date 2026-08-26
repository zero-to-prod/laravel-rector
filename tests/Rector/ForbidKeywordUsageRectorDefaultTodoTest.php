<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector;

use PHPUnit\Framework\Attributes\WithoutErrorHandler;

final class ForbidKeywordUsageRectorDefaultTodoTest extends RectorTestCase
{
    #[WithoutErrorHandler]
    public function test(): void
    {
        $this->doTestFile(__DIR__.'/Fixture/ForbidKeywordUsageDefaultTodo/leaves_the_default_todo.php.inc');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/forbid_keyword_usage_default_todo.php';
    }
}
