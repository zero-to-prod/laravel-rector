<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use Rector\Exception\ShouldNotHappenException;

final class ForbidAttributedClassDependencyRectorTest extends RectorTestCase
{
    #[WithoutErrorHandler]
    #[DataProvider('provideData')]
    public function test(string $filePath): void
    {
        $this->doTestFile($filePath);
    }

    #[WithoutErrorHandler]
    #[DataProvider('provideViolations')]
    public function test_reports_a_dependency_on_a_class_carrying_the_same_attribute(string $fixture, string $expectedMessage): void
    {
        expect(fn () => $this->doTestFile(__DIR__.'/Violation/ForbidAttributedClassDependency/'.$fixture))
            ->toThrow(ShouldNotHappenException::class, $expectedMessage);
    }

    /** @return Iterator<array{string}> */
    public static function provideData(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__.'/Fixture/ForbidAttributedClassDependency');
    }

    /** @return Iterator<array{string, string}> */
    public static function provideViolations(): Iterator
    {
        yield [
            'an_effect_naming_another_effect.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency\ChargeCard must not name '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\SendsMail: both carry '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\Effect.',
        ];

        yield [
            'an_action_naming_another_action.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\ForbidAttributedClassDependency\PlaceOrder must not name '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\PlacesOrder: both carry '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\Action.',
        ];
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/forbid_attributed_class_dependency.php';
    }
}
