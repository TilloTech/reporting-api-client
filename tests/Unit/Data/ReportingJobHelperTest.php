<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;

class ReportingJobHelperTest extends TestCase
{
    use ProvidesReportRequestHelpers, ConfiguresData;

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
     * @dataProvider reportRequestHelperProvider
     */
    public function all_request_required_fields_are_present(string $helperClass)
    {
        $jobHelper = new $helperClass($this->dataName());
        // helper instantiates all nested Dtos
        $jobHelper->spoofRequestMinimal();
        $this->addToAssertionCount(1);
    }

    /**
     * @test
     * @dataProvider reportRequestHelperProvider
     */
    public function all_request_fields_are_type_checked(string $helperClass)
    {
        $jobHelper = new $helperClass($this->dataName());
        // helper instantiates all nested Dtos
        $jobHelper->spoofRequestMaximal();
        $this->addToAssertionCount(1);
    }

    /**
     * @test
     * @dataProvider reportRequestHelperProvider
     */
    public function filter_dates_are_formatted_on_output(string $helperClass)
    {
        $jobHelper = new $helperClass($this->dataName());
        $outputs = $jobHelper->spoofRequestMinimal()->toArray();
        $this->assertEquals(
            $jobHelper->filtersDateTimeRange()['start_datetime'],
            $outputs['filters']['start_datetime']
        );
        $this->assertEquals(
            $jobHelper->filtersDateTimeRange()['end_datetime'],
            $outputs['filters']['end_datetime']
        );
    }
}