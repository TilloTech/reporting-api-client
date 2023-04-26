<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Responses;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;

class ReportingJobResponseDataTest extends TestCase
{
    use ProvidesReportRequestHelpers;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    /**
     * @test
     * @dataProvider reportRequestHelperProvider
     */
     public function all_response_fields_are_type_checked(string $helperClass, string $reportName)
     {
         $this->expectNotToPerformAssertions();
         // helper instantiates response
         $jobHelper = new $helperClass($reportName);
         $jobHelper->spoofRequestedJobResponse();
     }

}