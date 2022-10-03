<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\FinanceSalesReconciliationHelper;

class ReportingJobResponseDataTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    /**
     * @test
     */
     public function all_response_fields_are_type_checked()
     {
         $this->expectNotToPerformAssertions();
         // helper instantiates response
         $jobHelper = new FinanceSalesReconciliationHelper();
         $jobHelper->jobResponse();
     }

}