<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests;

use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Requests\RequestReportUrlRequestData;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;

class RequestReportUrlRequestDataTest extends TestCase
{
    use ConfiguresData;
    use WithFaker;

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
     */
    public function it_throws_validation_error_when_request_id_is_not_a_uuid()
    {
        // arrange
        $request_id = 'invalid';

        //act
        try {
            RequestReportUrlRequestData::validate([
                'request_id' => $request_id,
                'external_job_id' => "12345",
                'requester_id' => AbstractReportHelper::fixtureStartDateTime(),
            ]);
        } catch (ValidationException $e) {
            // assert
            $this->assertSame([
                'The request id field must be a valid UUID.'
            ], $e->validator->errors()->messages()['request_id']);
            return;
        }
    }
}