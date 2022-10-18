<?php /** @noinspection PhpUnhandledExceptionInspection */
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tillo\ReportingApiClient\Enums\SaleStatus;

class SaleStatusTest extends TestCase
{

    /**
     * @test
     * @dataProvider valuesProvider
     */
    public function it_has_expected_values($value)
    {
        EnumAssertions::assertIsEnumValue(SaleStatus::class, $value);
    }

    public function valuesProvider(): array
    {
        return [
            ['success'],
            ['cancelled'],
            ['processing'],
            ['pending'],
            ['requested'],
            ['error'],
        ];
    }

    /**
     * @test
     * @dataProvider caseValuesProvider
     */
    public function it_builds_from_any_case($value)
    {
        $enum = SaleStatus::from($value);
        $this->assertEquals('success', $enum->value);
    }

    public function caseValuesProvider(): array
    {
        return [
            ['success'],
            ['SUCCESS'],
            ['Success']
        ];
    }

}