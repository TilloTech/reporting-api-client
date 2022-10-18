<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\PartnerSalesHistoryHelper;

class PartnerSalesHistoryJobRequestDataTest extends TestCase
{

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    /**
     * @test
     * @dataProvider reportNameProvider
     */
    public function all_request_required_fields_are_present(string $reportName)
    {
        $jobHelper = new PartnerSalesHistoryHelper($reportName);
        $this->expectNotToPerformAssertions();
        // helper instantiates all nested Dtos
        $jobHelper->requestMinimal();
    }

    /**
     * @test
     * @dataProvider reportNameProvider
     */
     public function all_request_fields_are_type_checked(string $reportName)
     {
         $jobHelper = new PartnerSalesHistoryHelper($reportName);
         $this->expectNotToPerformAssertions();
         // helper instantiates all nested Dtos
         $jobHelper->requestMaximal();
     }

    /**
     * @test
     * @dataProvider reportNameProvider
     */
    public function filter_dates_are_formatted_on_output(string $reportName)
    {
        $jobHelper = new PartnerSalesHistoryHelper($reportName);
        $outputs = $jobHelper->requestMinimal()->toArray();
        $this->assertEquals(
            $jobHelper->filtersDateTimeRange()['start_datetime'],
            $outputs['filters']['start_datetime']
        );
        $this->assertEquals(
            $jobHelper->filtersDateTimeRange()['end_datetime'],
            $outputs['filters']['end_datetime']
        );
    }

    public function reportNameProvider(): array
    {
        return [
            [ReportName::partner_sales_history_detail()->value],
            [ReportName::partner_sales_history_summary()->value],
        ];
    }
}