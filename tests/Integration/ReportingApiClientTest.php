<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Integration;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use Spatie\Enum\Enum;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Transformers\ArrayableTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\LaravelData\Transformers\EnumTransformer;
use Tillo\ReportingApiClient\Data\ReportingJobResponseData;
use Tillo\ReportingApiClient\ReportingApiClient;
use Tillo\ReportingApiClient\ReportingApiClientException;
use Tillo\ReportingApiClient\ReportingApiClientServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesRequestHelpers;

/**
 * @covers \Tillo\ReportingApiClient\ReportingApiClient
 */
class ReportingApiClientTest extends TestCase
{
    use ProvidesRequestHelpers;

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

    /** @noinspection PhpUndefinedFieldInspection */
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
        try {
            $this->client->checkHealth();
            $this->addToAssertionCount(1);
        } catch (ReportingApiClientException $e) {
            $this->fail($e->getMessage());
        }
    }

    /**
     * error with code gen-1
     * @test
     * @dataProvider integratedRequestHelperProvider
     * @group integration
     */
    public function gen_1_unknown_error_is_wrapped_in_reporting_api_exception(string $helperClass): void
    {
        // given
        // fake a sample response
        Http::fake([
            '/api/jobs' => Http::response([
                'error' => [
                    'code' => 'gen-1',
                    'message' => 'An unknown error occurred.',
                    'error_id' => 'abc-123'
                ],
                200
            ])
        ]);
        // code: gen-1 = unknown error
        $jobHelper = new $helperClass($this->dataName());
        $requestData = $jobHelper->spoofRequestMinimal();
        $expectedMessageStartsWith = ReportingApiClientException::prepareMessage(
            $requestData->request_id,
            '/api/jobs',
            null
        );
        $expectedMessageContains = 'An unknown error occurred.';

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
     * error with code gen-2
     * @test
     * @dataProvider integratedRequestHelperProvider
     * @group integration
     */
    public function gen_2_invalid_arguments_response_error_is_wrapped_in_reporting_api_exception(string $helperClass): void
    {
        // given
        // fake a sample response
        Http::fake([
            '/api/jobs' => Http::response([
                'error' => [
                    'code' => 'gen-2',
                    'message' => 'The arguments passed in for this API call were invalid.',
                    'error_id' => 'abc-123'
                ],
                200
            ])
        ]);
        // code: gen-2 = invalid arguments
        $jobHelper = new $helperClass($this->dataName());
        $requestData = $jobHelper->spoofRequestMaximal();

        $expectedMessageStartsWith = ReportingApiClientException::prepareMessage(
            $requestData->request_id,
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
     * error with code gen-3
     * @test
     * @group integration
     */
    public function gen_3_invalid_arguments_response_error_is_wrapped_in_reporting_api_exception(): void
    {
        // given
        // fake a sample response
        $job_id = '0';
        $endpoint = "/api/jobs/$job_id/url";
        Http::fake([
            $endpoint => Http::response([
                'error' => [
                    'code' => 'gen-3',
                    'message' => 'The requested value could not be found. Please report this issue if you think this is a mistake.',
                    'error_id' => 'abc-123'
                ],
                200
            ])
        ]);
        // code: gen-3 = value not found

        $expectedMessageStartsWith = ReportingApiClientException::prepareMessage(
            null,
            $endpoint,
            null
        );
        $expectedMessageContains = 'The requested value could not be found. Please report this issue if you think this is a mistake.';

        try {
            // when
            $this->client->requestReportUrl($job_id);
        } catch (ReportingApiClientException $e) {
            // then
            $this->assertStringStartsWith($expectedMessageStartsWith, $e->getMessage());
            $this->assertStringContainsString($expectedMessageContains, $e->getMessage());
            $this->assertInstanceOf(RequestException::class, $e->getPrevious());
        }
    }

    /**
     * @test
     * @dataProvider integratedRequestHelperProvider
     * @group integration
     */
    public function maximal_job_request_data_returns_job_response_data(string $helperClass): void
    {
        $this->markTestSkipped();
        $jobHelper = new $helperClass($this->dataName());
        $requestData = $jobHelper->spoofRequestMaximal();

        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @dataProvider integratedRequestHelperProvider
     * @group integration
     */
    public function minimal_job_request_data_returns_job_response_data(string $helperClass): void
    {
        $jobHelper = new $helperClass($this->dataName());
        $requestData = $jobHelper->spoofRequestMinimal();
        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @dataProvider integratedRequestHelperProvider
     * @group integration
     */
    public function today_job_request_data_returns_job_response_data(string $helperClass): void
    {
        $jobHelper = new $helperClass($this->dataName());
        $day = Carbon::today()->toDateString();
        $requestData = $jobHelper->spoofRequestMinimal($day, $day);
        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @dataProvider integratedRequestHelperProvider
     * @group integration
     */
    public function yesterday_job_request_data_returns_job_response_data(string $helperClass): void
    {
        $jobHelper = new $helperClass($this->dataName());
        $day = Carbon::yesterday()->toDateString();
        $requestData = $jobHelper->spoofRequestMinimal($day, $day);
        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @dataProvider integratedRequestHelperProvider
     * @group integration
     */
    public function yesterday_today_job_request_data_returns_job_response_data(string $helperClass): void
    {
        $jobHelper = new $helperClass($this->dataName());
        $yesterday = Carbon::yesterday()->toDateString();
        $today = Carbon::today()->toDateString();
        $requestData = $jobHelper->spoofRequestMinimal($yesterday, $today);

        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @group integration
     */
    public function url_request_data_returns_url_response_data(): void
    {
        // given
        $job_id = '159'; // picked a random completed report in dev db
        // when
        $reportUrl = $this->client->requestReportUrl($job_id);
        // then
        $this->assertStringStartsWith('http', $reportUrl);
    }

}