<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;

class ReportingJobHelperTest extends TestCase
{
    use ConfiguresData;
    use ProvidesReportRequestHelpers;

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
    public function all_request_required_fields_are_present(string $helperClass, string $reportName)
    {
        $jobHelper = new $helperClass($reportName);
        // helper instantiates all nested Dtos
        $jobHelper->spoofJobRequestMinimal();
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
        $jobHelper->spoofJobRequestMaximal();
        $this->addToAssertionCount(1);
    }

    /**
     * @test
     * @dataProvider hubUserReportRequestHelperProvider
     */
    public function filter_dates_transform_to_correct_format_on_output(
        string $requester_id,
        string $startDateTime,
        string $endDateTime,
        array  $reportNames,
        string $helperClass
    ) {
        foreach ($reportNames as $reportName) {
            $jobHelper = new $helperClass($reportName);
            $outputs = $jobHelper->spoofJobRequestMinimal()->toArray();
            $this->assertEquals(
                $jobHelper->spoofDateTimeRangeProperties(
                    $startDateTime,
                    $endDateTime
                )['start_datetime'],
                $outputs['filters']['start_datetime'],
                "{$this->dataName()}:$reportName:$helperClass"
            );
            $this->assertEquals(
                $jobHelper->spoofDateTimeRangeProperties(
                    $startDateTime,
                    $endDateTime
                )['end_datetime'],
                $outputs['filters']['end_datetime'],
                "{$this->dataName()}:$reportName:$helperClass"
            );
        }
    }
}