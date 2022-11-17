<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use Illuminate\Support\Str;
use Spatie\Enum\Phpunit\EnumAssertions;

trait HasKebabCaseEnumTests
{
    /** @test */
    public function it_converts_snake_to_kebab(): void
    {
        $enumClass = static::$enumClass;
        $snake = 'a_b';
        $this->assertEquals('a-b', $enumClass::snakeToKebab($snake));
    }

    /**
     * @test
     * @dataProvider enumValueProvider
     */
    public function it_builds_from_kebab_case(string $enumValue): void
    {
        // given
        $enumClass = static::$enumClass;
        $enumLabel = $this->kebabToLabel($enumValue);

        // when
        $enum = $enumClass::from($enumValue);

        //then
        EnumAssertions::assertIsEnum($enum);
        EnumAssertions::assertSameEnumValue($enum, $enumValue);
        $this->assertEquals($enum->value, $enumValue);

        EnumAssertions::assertSameEnumLabel($enum, $enumLabel);
        $this->assertEquals($enum->label, $enumLabel);
    }

    /**
     * @test
     * @dataProvider enumValueProvider
     */
    public function it_has_expected_value(string $enumValue): void
    {
        EnumAssertions::assertIsEnumValue(static::$enumClass, $enumValue);
    }

    /**
     * @test
     * @dataProvider enumValueProvider
     */
    public function it_has_expected_label(string $enumValue): void
    {
        $enumClass = static::$enumClass;
        $enumLabel = $this->kebabToLabel($enumValue);
        EnumAssertions::assertIsEnumLabel($enumClass, $enumLabel);
    }

    /**
     * @test
     */
    public function it_has_expected_values(): void
    {
        $enumClass = static::$enumClass;
        $expected = [];
        foreach ($this->enumValueProvider() as $dataSet) {
            $expected[] = $dataSet[0];
        }
        $this->assertEquals($expected, $enumClass::toValues());
    }

    /**
     * @test
     */
    public function it_has_expected_labels(): void
    {
        $enumClass = static::$enumClass;
        $expected = [];
        foreach ($this->enumValueProvider() as $dataSet) {
            $enumValue = $dataSet[0];
            $expected[] = $this->kebabToLabel($enumValue);
        }
        $this->assertEquals($expected, $enumClass::toLabels());
    }

    /** @test */
    public function helper_converts_kebab_to_snake(): void
    {
        $this->assertEquals('a_b', $this->kebabToSnake('a-b'));
    }

    /** @test */
    public function helper_converts_kebab_to_label(): void
    {
        $this->assertEquals('A b', $this->kebabToLabel('a-b'));
    }

    public function kebabToLabel(string $kebab): string
    {
        $spaces = Str::replace('-',' ', $kebab);
        return Str::ucfirst($spaces);
    }

    public function kebabToSnake(string $kebab): string
    {
        $camel = Str::camel($kebab);
        return Str::snake($camel);
    }
}