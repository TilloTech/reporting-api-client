<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use Spatie\Enum\Phpunit\EnumAssertions;

trait HasKebabCaseEnumTests
{
    use ProvidesEnums;

    /** @test */
    public function it_converts_snake_to_kebab(): void
    {
        $enumClass = static::$enumClass;
        $snake = 'a_b';
        $this->assertEquals('a-b', $enumClass::snakeToKebab($snake));
    }

    /**
     * @test
     * @dataProvider enumValueLabelProvider
     */
    public function it_builds_from_kebab_case(string $enumValue, string $enumLabel): void
    {
        // given
        $enumClass = static::$enumClass;

        // when
        $enum = $enumClass::from($enumValue);

        //then
        EnumAssertions::assertIsEnum($enum);

        EnumAssertions::assertSameEnumValue($enum, $enumValue);
        EnumAssertions::assertIsEnumValue($enumClass, $enumValue);
        $this->assertEquals($enum->value, $enumValue);

        EnumAssertions::assertSameEnumLabel($enum, $enumLabel);
        EnumAssertions::assertIsEnumLabel($enumClass, $enumLabel);
        $this->assertEquals($enum->label, $enumLabel);
    }

    /**
     * @test
     * @dataProvider enumValuesProvider
     */
    public function it_has_expected_values(array $expectedValues): void
    {
        $enumClass = static::$enumClass;
        $this->assertEquals($expectedValues, $enumClass::toValues());
    }

    /**
     * @test
     * @dataProvider enumLabelsProvider
     */
    public function it_has_expected_labels(array $expectedLabels): void
    {
        $enumClass = static::$enumClass;
        $this->assertEquals($expectedLabels, $enumClass::toLabels());
    }
}