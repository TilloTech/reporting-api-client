<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Integration;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use Spatie\Enum\Enum;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Transformers\ArrayableTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\LaravelData\Transformers\EnumTransformer;
use Tillo\ReportingApiClient\Tests\Helpers\FinanceSalesReconciliationHelper;
use Tillo\ReportingApiClient\Data\ReportingJobResponseData;
use Tillo\ReportingApiClient\ReportingApiClient;
use Tillo\ReportingApiClient\ReportingApiClientException;
use Tillo\ReportingApiClient\ReportingApiClientServiceProvider;

class ReportingApiClientTest extends TestCase
{

    protected ReportingApiClient $client;

    public function setUp(): void
    {
        parent::setUp();
        $this->client = app(ReportingApiClient::class);
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
            ReportingApiClientServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app->config->set('reporting-api-client.url', 'http://reporting.dev.tillo.dev:8080');
        $app->config->set('reporting-api-client.timeout', '5');

        $enumClass = Enum::class;
        $app->config->set("data.transformers.$enumClass", EnumTransformer::class);
        $dateTimeClass = DateTimeInterface::class;
        $app->config->set("data.transformers.$dateTimeClass", DateTimeInterfaceTransformer::class);
        $arrayableClass = Arrayable::class;
        $app->config->set("data.transformers.$arrayableClass", ArrayableTransformer::class);
    }

    /**
     * @test
     * @group integration
     */
    public function check_reporting_service_health(): void
    {
        $this->expectNotToPerformAssertions();
        try {
            $this->client->checkHealth();
        } catch (ReportingApiClientException $e) {
            $this->fail($e->getMessage());
        }
    }

    /**
     * error with code gen-1
     * @test
     * @group integration
     */
    public function gen_1_unknown_error_is_wrapped_in_reporting_api_exception(): void
    {
        // given
        // fake a sample response
        Http::fake([
            '/api/jobs' => Http::response([
                'error' => [
                    'code' => 'gen-1',
                    'message' => 'An unknown error occurred.',
                    'error_id' => 'abcd-1234'
                ],
                200
            ])
        ]);
        // code: gen-1 = unknown error
        $jobHelper = new FinanceSalesReconciliationHelper();
        $requestData = $jobHelper->spoofRequestMinimal();
        $expectedMessageStartsWith = ReportingApiClientException::prepareMessage(
            $requestData->report_request_id,
            '/api/jobs',
            null
        );
        $expectedMessageContains = 'An unknown error occurred.';

        try {
            // when
            $response = $this->client->requestReport($requestData);
        } catch (ReportingApiClientException $e) {
            // then
            $this->assertStringStartsWith($expectedMessageStartsWith, $e->getMessage());
            $this->assertStringContainsString($expectedMessageContains, $e->getMessage());
            $this->assertInstanceOf(RequestException::class, $e->getPrevious());
        }
    }

    /**
     * error with code gen-2
     * @test
     * @group integration
     */
    public function gen_2_invalid_arguments_response_error_is_wrapped_in_reporting_api_exception(): void
    {
        // given
        // fake a sample response
        Http::fake([
            '/api/jobs' => Http::response([
                'error' => [
                    'code' => 'gen-2',
                    'message' => 'The arguments passed in for this API call were invalid.',
                    'error_id' => 'abcd-1234'
                ],
                200
            ])
        ]);
        // code: gen-1 = unknown error
        $jobHelper = new FinanceSalesReconciliationHelper();
        $requestData = $jobHelper->spoofRequestMaximal();

        $expectedMessageStartsWith = ReportingApiClientException::prepareMessage(
            $requestData->report_request_id,
            '/api/jobs',
            null
        );
        $expectedMessageContains = 'The arguments passed in for this API call were invalid.';

        try {
            // when
            $this->client->requestReport($requestData);
        } catch (ReportingApiClientException $e) {
            // then
            $this->assertStringStartsWith($expectedMessageStartsWith, $e->getMessage());
            $this->assertStringContainsString($expectedMessageContains, $e->getMessage());
            $this->assertInstanceOf(RequestException::class, $e->getPrevious());
        }
    }

    /**
     * @test
     * @group integration
     */
    public function vanilla_job_request_data_returns_job_response_data(): void
    {
        $jobHelper = new FinanceSalesReconciliationHelper();
        $requestData = $jobHelper->spoofRequestMaximal();
        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

}