<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Integration;

use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\RequestedReportData;
use Tillo\ReportingApiClient\Data\Requests\DeleteReportRequestData;
use Tillo\ReportingApiClient\Data\Requests\ListRequestedReportsRequestData;
use Tillo\ReportingApiClient\Data\Requests\RequestReportUrlRequestData;
use Tillo\ReportingApiClient\Data\Responses\ListRequestedReportsResponseData;
use Tillo\ReportingApiClient\Data\Responses\ReportingJobResponseData;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\ReportingApiClient;
use Tillo\ReportingApiClient\ReportingApiClientException;
use Tillo\ReportingApiClient\ReportingApiClientServiceProvider;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesReportRequestHelpers;
use Tillo\ReportingApiClient\Tests\Helpers\ReportHelper;

/**
 * @covers \Tillo\ReportingApiClient\ReportingApiClient
 * @noinspection
 */
class ReportingApiClientTest extends TestCase
{
    use ConfiguresData;
    use ProvidesReportRequestHelpers;
    use WithFaker;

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
        $app->config->set('reporting-api-client.url', env("REPORTING_API_URL"));
        $app->config->set('reporting-api-client.timeout', '5');

        $this->configureData($app);
    }

    /**
     * @test
     * @group integration
     */
    public function check_health(): void
    {
        try {
            $this->client->checkHealth();
            $this->addToAssertionCount(1);
        } catch (ReportingApiClientException $e) {
            $this->fail($e->getMessage());
        }
    }

    /**
     * Unhappy path throws ReportingApiException, and includes the previous originating exception
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     * @group api-contract
     */
    public function request_report_throws_code_gen_1_on_unknown_error(string $helperClass, string $reportName)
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
        $jobHelper = new $helperClass($reportName);
        $requestData = $jobHelper->spoofJobRequestMinimal();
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
     * Unhappy path throws ReportingApiException, and includes the previous originating exception
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     * @group api-contract
     */
    public function request_report_throws_code_gen_2_on_invalid_arguments(string $helperClass): void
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
        $requestData = $jobHelper->spoofJobRequestMaximal();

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
     * Unhappy path throws ReportingApiException, and includes the previous originating exception
     * @test
     * @group api-contract
     */
    public function request_report_url_throws_code_gen_3_on_response_error(): void
    {
        // given
        // fake a request
        $requestData = RequestReportUrlRequestData::from([
            'job_id' => '0',
            'request_id' => $this->faker->uuid,
            'requester_id' => '67890',
        ]);

        // fake a sample response
        $endpoint = ReportingApiClient::buildRequestReportUrl($requestData);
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
            $this->client->requestReportUrl($requestData);
        } catch (ReportingApiClientException $e) {
            // then
            $this->assertStringStartsWith($expectedMessageStartsWith, $e->getMessage());
            $this->assertStringContainsString($expectedMessageContains, $e->getMessage());
            $this->assertInstanceOf(RequestException::class, $e->getPrevious());
        }
    }

    /**
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     * @group api-contract
     */
    public function request_report_with_maximal_payload(string $helperClass, string $reportName)
    {
        $jobHelper = new $helperClass($reportName);
        $requestData = $jobHelper->spoofJobRequestMaximal();

        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData, $reportName);
    }

    /**
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     * @group api-contract
     */
    public function request_report_with_minimal_payload(string $helperClass): void
    {
        $jobHelper = new $helperClass($this->dataName());
        $requestData = $jobHelper->spoofJobRequestMinimal();
        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     * @group api-contract
     */
    public function request_report_with_date_range_today(string $helperClass, string $reportName)
    {
        $jobHelper = new $helperClass($reportName);
        $day = Carbon::today()->toDateString();
        $requestData = $jobHelper->spoofJobRequestMinimal($day, $day);
        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     * @group api-contract
     */
    public function request_report_with_date_range_yesterday(string $helperClass): void
    {
        $jobHelper = new $helperClass($this->dataName());
        $day = Carbon::yesterday()->toDateString();
        $requestData = $jobHelper->spoofJobRequestMinimal($day, $day);
        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @dataProvider integratedReportRequestHelperProvider
     * @group api-contract
     */
    public function request_report_with_date_range_from_yesterday_to_today(string $helperClass, string $reportName)
    {
        $jobHelper = new $helperClass($reportName);
        $yesterday = Carbon::yesterday()->toDateString();
        $today = Carbon::today()->toDateString();
        $requestData = $jobHelper->spoofJobRequestMinimal($yesterday, $today);

        $responseData = $this->client->requestReport($requestData);
        $this->assertInstanceOf(ReportingJobResponseData::class, $responseData);
    }

    /**
     * @test
     * @group api-contract
     */
    public function request_report_url(): void
    {
        // given
        $requester_id = ReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID;
        // any completed job will do as source of url
        $job = $this->pickFirstCompletedJob($requester_id);

        $requestData = RequestReportUrlRequestData::from([
            'job_id' => $job->job_id,
            'request_id' => $this->faker->uuid,
            'requester_id' => $requester_id,
            'external_job_id' => $job->external_job_id,
        ]);

        // when
        $reportUrl = $this->client->requestReportUrl($requestData);

        // then
        $this->assertStringStartsWith('http', $reportUrl);
    }

    /**
     * @test
     * @group api-contract
     */
    public function it_uses_the_fallback_job_id_in_url_creation_when_external_id_null(): void
    {
        // given
        $requester_id = ReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID;
        // any completed job will do as source of url
        $job = $this->pickFirstCompletedJob($requester_id);

        $requestData = RequestReportUrlRequestData::from([
            'job_id' => $job->job_id,
            'request_id' => $this->faker->uuid,
            'requester_id' => $requester_id,
            'external_job_id' => null,
        ]);

        // when
        $reportUrl = $this->client->requestReportUrl($requestData);

        // then
        $this->assertStringStartsWith('http', $reportUrl);
    }

    private function pickFirstCompletedJob(string $requesterId): RequestedReportData
    {
        $requestData = ListRequestedReportsRequestData::from([
            'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
            'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
            'request_id' => $this->faker->uuid,
            'requester_id' => $requesterId,
        ]);

        $responseData = $this->client->listRequestedReports($requestData);

        return $responseData->jobs->toCollection()->where('status','=',ReportStatus::completed())->first();
    }

    /**
     * Hits endpoint and asserts that appropriate number of DTOs are returned
     * @test
     * @group integration
     * @dataProvider hubUserReportRequestHelperProvider
     */
    public function it_lists_requested_reports_in_default_desc_sort_order(
        string $requester_id,
        array  $expectedReportNames
    ): void {
        // given
        $startDateTime = AbstractReportHelper::fixtureStartDateTime();
        $endDateTime = AbstractReportHelper::fixtureEndDateTime();

        $requestData = ListRequestedReportsRequestData::from([
            'start_datetime' => $startDateTime,
            'end_datetime' => $endDateTime,
            'request_id' => $this->faker->uuid,
            'requester_id' => $requester_id,
        ]);

        // when
        $responseData = $this->client->listRequestedReports($requestData);

        // then
        $this->assertInstanceOf(ListRequestedReportsResponseData::class, $responseData);
        // 2 reports each - 1 with minimal and 1 with maximal filters
        foreach ($expectedReportNames as $expectedReportName) {
            $matchingJobs = $responseData->jobs
                ->toCollection()
                ->filter(fn($job) => $job->report_name->value == $expectedReportName);
            $this->assertCount(2, $matchingJobs, "$expectedReportName:$requester_id:$startDateTime:$endDateTime");

            $prevDate = null;
            foreach ($matchingJobs as $job) {
                $this->assertInstanceOf(RequestedReportData::class, $job);
                $this->assertContains($job->report_name->value, $expectedReportNames);
                if (isset($prevDate)) {
                    $this->assertLessThanOrEqual($prevDate, $job->created);
                }
                $prevDate = $job->created;
            }
        }
    }

    /**
     * All reports support sort order by created_at, here we test both ASC|DESC on a sample report
     * @test
     * @group integration
     * @dataProvider provideSortOrder
     */
    public function it_lists_requested_report_in_given_sort_order(
        string $order_by,
        string $compareMethod
    ): void {
        // given
        $requestData = ListRequestedReportsRequestData::from([
            'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
            'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
            'request_id' => $this->faker->uuid,
            'requester_id' => ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
            'order_by' => $order_by
        ]);

        // when
        $responseData = $this->client->listRequestedReports($requestData);

        // then
        $this->assertInstanceOf(ListRequestedReportsResponseData::class, $responseData);

        foreach ($responseData->jobs as $job) {
            if (isset($prevDate)) {
                $this->$compareMethod($prevDate, $job->created);
            }
            $prevDate = $job->created;
        }
    }

    /**
     * @test
     * @throws Exception
     */
    public function it_deletes_a_valid_report_job()
    {
        // given
        $listRequestedReportsResponse = [
            'job_id' => 1,
            'request_id' => $this->faker->uuid,
            'requester_id' => '1234',
            'external_job_id' => '5555',
        ];
        $requestData = DeleteReportRequestData::from($listRequestedReportsResponse);
        Http::fake();

        // when
        try {
            $this->client->deleteReport($requestData);
        } catch (Exception) {
            $this->fail('Delete request failed');
        }

        // then
        Http::assertSent(fn (Request $request) => (
            $request->toPsrRequest()->getMethod() === 'DELETE'
            && $request->toPsrRequest()->getUri()->getPath() === sprintf('/api/jobs/%d', $requestData->external_job_id)
            && $request->toPsrRequest()->getUri()->getQuery() === sprintf('request_id=%s&requester_id=%s', $requestData->request_id, $requestData->requester_id)
        ));
    }

    /**
     * @test
     * @throws Exception
     */
    public function it_throws_an_exception_when_deleting_a_non_existent_job()
    {
        // given
        $listRequestedReportsResponse = [
            'job_id' => 1,
            'request_id' => $this->faker->uuid,
            'requester_id' => '1234',
        ];
        $requestData = DeleteReportRequestData::from($listRequestedReportsResponse);
        $endpointUrl = ReportingApiClient::buildDeleteReportUrl($requestData);
        $expectedMessage = sprintf(
            'Request %s failed to reporting-api endpoint %s.',
            $requestData->request_id,
            $endpointUrl
        );

        Http::fake([
            $endpointUrl => Http::response(['detail' => []], 422)
        ]);

        // when
        try {
            $this->client->deleteReport($requestData);
        } catch (ReportingApiClientException $exception) {
            $this->assertEquals(
                ReportingApiClient::PRE_RESPONSE_ERROR_CODE,
                $exception->getCode()
            );
            $this->assertEquals($expectedMessage, $exception->getMessage());
            return;
        }
        // then
        $this->fail('Expected exception not thrown');
    }

    public function provideSortOrder(): array
    {
        return [
            ['created_at|ASC', 'assertGreaterThanOrEqual'],
            ['created_at|DESC', 'assertLessThanOrEqual'],
        ];
    }
}