<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use Rector\Exception\ShouldNotHappenException;

final class ForbidClassUsageRectorTest extends RectorTestCase
{
    #[WithoutErrorHandler]
    #[DataProvider('provideData')]
    public function test(string $filePath): void
    {
        $this->doTestFile($filePath);
    }

    #[WithoutErrorHandler]
    #[DataProvider('provideViolations')]
    public function test_reports_a_forbidden_class(string $fixture, int $line): void
    {
        expect(fn () => $this->doTestFile(__DIR__.'/Violation/ForbidClassUsage/'.$fixture))
            ->toThrow(ShouldNotHappenException::class, 'do not use ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy. See ')
            ->and(fn () => $this->doTestFile(__DIR__.'/Violation/ForbidClassUsage/'.$fixture))
            ->toThrow(ShouldNotHappenException::class, '.php:'.$line);
    }

    /** @return Iterator<array{string}> */
    public static function provideData(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__.'/Fixture/ForbidClassUsage');
    }

    /** @return Iterator<array{string, int}> */
    public static function provideViolations(): Iterator
    {
        yield ['an_import.php.inc', 5];
        yield ['a_parent_named_in_full.php.inc', 5];
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/forbid_class_usage.php';
    }
}
