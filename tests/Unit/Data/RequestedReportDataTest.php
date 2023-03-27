<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Throwable;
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
     * @dataProvider reportRequestHelperProvider
     */
    public function hydrates_from_list_requested_reports_response(string $helperClass)
    {
        $reportName = $this->dataName();
        $helper = new $helperClass($reportName);
        $listRequestedReportsResponse = [
            'job_id' => 1,
            'report_name' => $reportName,
            'status' => ReportStatus::completed()->value,
            'file_extension' => 'CSV',
            'created' => '2023-03-01 00:00:00',
            'filters' => $helper->spoofJobFiltersMaximal(),
            'scheduled_job_id' => null
        ];
        try {
            RequestedReportData::from($listRequestedReportsResponse);
            $this->addToAssertionCount(1);
        } catch (Throwable) {
            $this->fail();
        }
    }

}