<?php

declare(strict_types=1);

namespace ZeroToProd\LaravelRector\Tests\Rector;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use Rector\Exception\ShouldNotHappenException;

final class EnforceRegisteredClassRectorTest extends RectorTestCase
{
    #[WithoutErrorHandler]
    #[DataProvider('provideData')]
    public function test(string $filePath): void
    {
        $this->doTestFile($filePath);
    }

    #[WithoutErrorHandler]
    #[DataProvider('provideViolations')]
    public function test_reports_a_class_its_registry_does_not_name(string $fixture, string $expectedMessage): void
    {
        expect(fn () => $this->doTestFile(__DIR__.'/Violation/EnforceRegisteredClass/'.$fixture))
            ->toThrow(ShouldNotHappenException::class, $expectedMessage);
    }

    /** @return Iterator<array{string}> */
    public static function provideData(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__.'/Fixture/EnforceRegisteredClass');
    }

    /** @return Iterator<array{string, string}> */
    public static function provideViolations(): Iterator
    {
        yield [
            'an_unregistered_class.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass\ForgottenPlugin is not registered on '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\PluginRegistry.',
        ];

        yield [
            'an_unregistered_tool.php.inc',
            'ZeroToProd\LaravelRector\Tests\Rector\Fixture\EnforceRegisteredClass\MissingTool is not registered on '
            .'ZeroToProd\LaravelRector\Tests\Rector\Source\ToolRegistry.',
        ];
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/enforce_registered_class.php';
    }
}
