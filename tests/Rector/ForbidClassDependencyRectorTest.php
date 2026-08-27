<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use Rector\Exception\ShouldNotHappenException;

final class ForbidClassDependencyRectorTest extends RectorTestCase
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
        expect(fn () => $this->doTestFile(__DIR__.'/Violation/ForbidClassDependency/'.$fixture))
            ->toThrow(ShouldNotHappenException::class, $expectedMessage);
    }

    /** @return Iterator<array{string}> */
    public static function provideData(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__.'/Fixture/ForbidClassDependency');
    }

    /** @return Iterator<array{string, string}> */
    public static function provideViolations(): Iterator
    {
        yield [
            'an_exact_class_named_in_full.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependency\Sub must not name '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\Legacy.',
        ];

        yield [
            'a_bare_name_prefix_match.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidClassDependency must not name ReflectionClass.',
        ];
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/forbid_class_dependency.php';
    }
}
