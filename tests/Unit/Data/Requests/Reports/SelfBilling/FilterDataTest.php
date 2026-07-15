<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\SelfBilling;

use Carbon\Carbon;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Requests\Reports\SelfBilling\FilterData;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;

class FilterDataTest extends TestCase
{
    use ConfiguresData;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $this->configureData($app);
    }

    /**
     * @test
     */
    public function it_maps_to_correct_datetime_keys(): void
    {
        // Arrange
        $startDate = Carbon::parse('2025-01-01')->format('Y-m-d H:i:s');
        $endDate = Carbon::parse('2025-05-01')->format('Y-m-d H:i:s');

        // Act
        $result = FilterData::from([
            'issued_start_datetime' => $startDate,
            'issued_end_datetime' => $endDate,
            'min_period_end_date' => 'string',
            'max_period_end_date' => 'another string',
            'min_period_start_date' => 'yet another string',
            'max_period_start_date' => 'another other string',
        ]);

        // Assert
        $this->assertSame($startDate, $result->start_datetime->format('Y-m-d H:i:s'));
        $this->assertSame($endDate, $result->end_datetime->format('Y-m-d H:i:s'));
        $this->assertSame('string', $result->min_period_end_date);
        $this->assertSame('another string', $result->max_period_end_date);
        $this->assertSame('yet another string', $result->min_period_start_date);
        $this->assertSame('another other string', $result->max_period_start_date);
    }

    /**
     * @test
     */
    public function it_allows_standard_datetime_keys(): void
    {
        // Arrange
        $startDate = Carbon::parse('2025-01-01')->format('Y-m-d H:i:s');
        $endDate = Carbon::parse('2025-05-01')->format('Y-m-d H:i:s');

        // Act
        $result = FilterData::from([
            'start_datetime' => $startDate,
            'end_datetime' => $endDate,
            'min_period_end_date' => 'string',
            'max_period_end_date' => 'another string',
            'min_period_start_date' => 'yet another string',
            'max_period_start_date' => 'another other string',
        ]);

        // Assert
        $this->assertSame($startDate, $result->start_datetime->format('Y-m-d H:i:s'));
        $this->assertSame($endDate, $result->end_datetime->format('Y-m-d H:i:s'));
        $this->assertSame('string', $result->min_period_end_date);
        $this->assertSame('another string', $result->max_period_end_date);
        $this->assertSame('yet another string', $result->min_period_start_date);
        $this->assertSame('another other string', $result->max_period_start_date);
    }
}