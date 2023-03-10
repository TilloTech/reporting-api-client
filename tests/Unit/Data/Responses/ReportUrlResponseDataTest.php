<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Responses;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Responses\ReportUrlResponseData;

class ReportUrlResponseDataTest extends TestCase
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
         ReportUrlResponseData::from([
             'error' => null,
             'url' => 'abc',
         ]);
     }

}