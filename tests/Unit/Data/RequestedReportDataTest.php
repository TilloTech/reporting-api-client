<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\RequestedReportData;
use Tillo\ReportingApiClient\Enums\ReportName;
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

    /**
     * @test
     */
    public function it_store_the_retrieved_report_name_into_scheduled_job_type(): void
    {
        // Given
        $listRequestedReportsResponse = [
            'report_name' => 'new-but-unsupported-report-name',
            'status' => ReportStatus::completed()->value,
            'file_extension' => 'CSV',
            'created' => '2023-03-01 00:00:00',
            'filters' => [
                'start_datetime' => '2023-03-01 00:00:00',
                'end_datetime' => '2023-03-01 00:00:00',
            ],
            'external_job_id' => 'externalJobId123',
        ];

        // When
        $data = RequestedReportData::from($listRequestedReportsResponse);

        // Then
        $this->assertEquals(ReportName::unknown(), $data->report_name);
        $this->assertEquals('new-but-unsupported-report-name', $data->report_type);
    }

}