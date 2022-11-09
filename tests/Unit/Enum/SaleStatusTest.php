<?php /** @noinspection PhpUnhandledExceptionInspection */
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Tests\Helpers\HasEnumTests;

class SaleStatusTest extends TestCase
{
    use HasEnumTests;

    static string $enumClass = SaleStatus::class;

    public function enumMethodNamesProvider(): array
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