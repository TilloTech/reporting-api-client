<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\RequestedReportData;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;

class RequestedReportDataTest extends TestCase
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
     * @dataProvider integratedReportRequestHelperProvider
     */
    public function hydrates_from_list_requested_reports_response(string $helperClass, string $reportName)
    {
        $helper = new $helperClass($reportName);
        $listRequestedReportsResponse = [
            'job_id' => 1,
            'report_name' => $reportName,
            'status' => ReportStatus::completed()->value,
            'file_extension' => 'CSV',
            'created' => '2023-03-01 00:00:00',
            'filters' => $helper->spoofJobFiltersMaximal(),
            'scheduled_job_id' => null,
            'external_job_id' => 'externalJobId123',
        ];
        RequestedReportData::from($listRequestedReportsResponse);
        $this->addToAssertionCount(1);
    }

    /**
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     */
    public function selects_the_right_filter_cast_class_for_the_report_type(string $helperClass, string $reportName, string $expectedFilterClass): void
    {
        $helper = new $helperClass($reportName);
        $listRequestedReportsResponse = [
            'job_id' => 1,
            'report_name' => $reportName,
            'status' => ReportStatus::completed()->value,
            'file_extension' => 'CSV',
            'created' => '2023-03-01 00:00:00',
            'filters' => $helper->spoofJobFiltersMaximal(),
            'scheduled_job_id' => null,
            'external_job_id' => 'externalJobId123',
        ];

        // Act
        $data = RequestedReportData::from($listRequestedReportsResponse);

        // Assert
        $this->assertInstanceOf($expectedFilterClass, $data->filters);
    }

}