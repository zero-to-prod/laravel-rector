<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use Rector\Exception\ShouldNotHappenException;

final class ForbidNamespaceDependencyRectorTest extends RectorTestCase
{
    #[WithoutErrorHandler]
    #[DataProvider('provideData')]
    public function test(string $filePath): void
    {
        $this->doTestFile($filePath);
    }

    #[WithoutErrorHandler]
    #[DataProvider('provideViolations')]
    public function test_reports_a_forbidden_dependency(string $fixture, string $expectedMessage): void
    {
        expect(fn () => $this->doTestFile(__DIR__.'/Violation/ForbidNamespaceDependency/'.$fixture))
            ->toThrow(ShouldNotHappenException::class, $expectedMessage);
    }

    /** @return Iterator<array{string}> */
    public static function provideData(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__.'/Fixture/ForbidNamespaceDependency');
    }

    /** @return Iterator<array{string, string}> */
    public static function provideViolations(): Iterator
    {
        yield [
            'a_namespace_below_it.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency must not name '
            .'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency\AdminLink\Plugin.',
        ];

        yield [
            'a_forbidden_namespace_named_in_full.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidNamespaceDependency\Sub must not name '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy.',
        ];
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/forbid_namespace_dependency.php';
    }
}
