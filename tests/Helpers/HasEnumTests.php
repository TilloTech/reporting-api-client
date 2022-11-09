<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use Spatie\Enum\Phpunit\EnumAssertions;

trait HasEnumTests
{

    /**
     * @test
     * @dataProvider enumMethodNamesProvider
     */
    public function it_has_expected_values(string $enumMethodName): void
    {
        EnumAssertions::assertIsEnumValue(static::$enumClass, $enumMethodName);
    }

    /**
     * @test
     * @dataProvider enumMethodNamesProvider
     */
    public function it_has_expected_labels(string $enumMethodName): void
    {
        EnumAssertions::assertIsEnumLabel(static::$enumClass, $enumMethodName);
    }

}