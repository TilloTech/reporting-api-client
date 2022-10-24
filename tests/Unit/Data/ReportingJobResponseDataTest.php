<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesRequestHelpers;

class ReportingJobResponseDataTest extends TestCase
{
    use ProvidesRequestHelpers;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    /**
     * @test
     * @dataProvider requestHelperProvider
     */
     public function all_response_fields_are_type_checked(string $helperClass)
     {
         $this->expectNotToPerformAssertions();
         // helper instantiates response
         $jobHelper = new $helperClass($this->dataName());
         $jobHelper->jobResponse();
     }

}