<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\FinanceSalesReconciliationHelper;
use Tillo\ReportingApiClient\Tests\Helpers\ReportingJobHelper;

class FinanceSalesReconciliationJobRequestDataTest extends TestCase
{
    protected ReportingJobHelper $jobHelper;
    
    public function setUp(): void
    {
        parent::setUp();
        $this->jobHelper = new FinanceSalesReconciliationHelper();
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    /**
     * @test
     */
    public function all_request_required_fields_are_present()
    {
        $this->expectNotToPerformAssertions();
        // helper instantiates all nested Dtos
        $this->jobHelper->spoofRequestMinimal();
    }

    /**
     * @test
     */
     public function all_request_fields_are_type_checked()
     {
         $this->expectNotToPerformAssertions();
         // helper instantiates all nested Dtos
         $this->jobHelper->spoofRequestMaximal();
     }

    /**
     * @test
     */
    public function filter_dates_are_formatted_on_output()
    {
        $jobHelper = new FinanceSalesReconciliationHelper();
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