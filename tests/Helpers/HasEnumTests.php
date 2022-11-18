<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use Spatie\Enum\Phpunit\EnumAssertions;

trait HasEnumTests
{
    use ProvidesEnums;

    /**
     * @test
     * @dataProvider enumValueProvider
     */
    public function it_has_expected_values(string $enumValue): void
    {
        EnumAssertions::assertIsEnumValue(static::$enumClass, $enumValue);
    }

    /**
     * @test
     * @dataProvider enumLabelProvider
     */
    public function it_has_expected_labels(string $enumLabel): void
    {
        EnumAssertions::assertIsEnumLabel(static::$enumClass, $enumLabel);
    }

}