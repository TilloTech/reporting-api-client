<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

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

    /** @test */
    public function it_converts_kebab_to_snake(): void
    {
        $enumClass = static::$enumClass;
        $kebab = 'a-b';
        $this->assertEquals('a_b', $enumClass::kebabToSnake($kebab));
    }

    /**
     * @test
     * @dataProvider enumMethodNamesProvider
     */
    public function it_builds_from_kebab_case(string $enumMethodName): void
    {
        // given
        $enumClass = static::$enumClass;
        $kebab = $enumClass::snakeToKebab($enumMethodName);

        // when
        $enum = $enumClass::fromKebab($kebab);

        //then
        EnumAssertions::assertIsEnum($enum);
        EnumAssertions::assertSameEnumValue($enum, $kebab);
        $this->assertEquals($enum->value, $kebab);

        EnumAssertions::assertSameEnumLabel($enum, $kebab);
        $this->assertEquals($enum->label, $kebab);
    }

    /**
     * @test
     * @dataProvider enumMethodNamesProvider
     */
    public function it_has_expected_values(string $enumMethodName): void
    {
        $enumClass = static::$enumClass;
        $kebab = $enumClass::snakeToKebab($enumMethodName);
        EnumAssertions::assertIsEnumValue(static::$enumClass, $kebab);
    }

    /**
     * @test
     * @dataProvider enumMethodNamesProvider
     */
    public function it_has_expected_labels(string $enumMethodName): void
    {
        $enumClass = static::$enumClass;
        $kebab = $enumClass::snakeToKebab($enumMethodName);
        EnumAssertions::assertIsEnumLabel(static::$enumClass, $kebab);
    }

}