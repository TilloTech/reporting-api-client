<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient;

use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Throwable;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Requests\ReportUrlRequestData;
use Tillo\ReportingApiClient\Data\Responses\ListRequestedReportsResponseData;
use Tillo\ReportingApiClient\Data\Responses\ReportingJobResponseData;
use Tillo\ReportingApiClient\Data\Responses\ReportUrlResponseData;

/**
 * Must be connected to Tillo vpn to use this client
 */
class ReportingApiClient
{

    public const PRE_RESPONSE_ERROR_CODE = 1;
    public const RESPONSE_ERROR_CODE     = 2;

    public function __construct(
        public string $baseUrl,
        public int    $timeout,
        public int    $retries
    )
    {
    }

    /**
     * @throws ReportingApiClientException
     */
    public function checkHealth(): void
    {
        $endpoint = '/health';
        $this->getRequest($endpoint);
    }

    /**
     * @throws ReportingApiClientException
     */
    public function requestReport(ReportingJobRequestData $requestData): ReportingJobResponseData
    {
        $endpoint = '/api/jobs';
        $response = $this->postRequest(
            $endpoint,
            $requestData->toArray(),
            $requestData->request_id
        );

        try {
            return ReportingJobResponseData::from($response->json());
        } catch (Throwable $previousException) {
            throw ReportingApiClientException::buildException(
                ReportingApiClient::RESPONSE_ERROR_CODE,
                $endpoint,
                $requestData->request_id,
                $previousException,
                $response->body()
            );
        }
    }

    /**
     * @throws ReportingApiClientException
     */
    public function requestReportUrl(ReportUrlRequestData $requestData): string
    {
        $endpoint = self::buildRequestReportUrl($requestData);
        $response = $this->getRequest($endpoint);

        try {
            return ReportUrlResponseData::from($response->json())->url;
        } catch (Throwable $previousException) {
            throw ReportingApiClientException::buildException(
                ReportingApiClient::RESPONSE_ERROR_CODE,
                $endpoint,
                null,
                $previousException,
                $response->body()
            );
        }
    }

    /**
     * @throws ReportingApiClientException
     */
    public function listRequestedReports(string $userId, string $startDateTime, string $endDateTime): ListRequestedReportsResponseData
    {
        $endpoint = "/api/users/$userId/jobs";
        $response = $this->getRequest($endpoint, [
            'start_datetime' => $startDateTime,
            'end_datetime' => $endDateTime
        ]);

        try {
            return ListRequestedReportsResponseData::from($response->json());
        } catch (Throwable $previousException) {
            throw ReportingApiClientException::buildException(
                ReportingApiClient::RESPONSE_ERROR_CODE,
                $endpoint,
                null,
                $previousException,
                $response->body()
            );
        }
    }

    /**
     * Not all endpoints have requestParams
     * Not all endpoints require a unique client requestId
     * @throws ReportingApiClientException
     */
    protected function getRequest(string $endpoint, array $requestParams = [], string $requestId = ''): Response
    {
        return $this->sendRequest('GET', $endpoint, $requestParams, $requestId);
    }

    /**
     * Not all endpoints have requestParams
     * Not all endpoints require a unique client requestId
     * @throws ReportingApiClientException
     */
    protected function postRequest(string $endpoint, array $requestParams = [], string $requestId = ''): Response
    {
        return $this->sendRequest('POST', $endpoint, $requestParams, $requestId);
    }

    /**
     * @throws ReportingApiClientException
     */
    protected function sendRequest(
        string $httpVerb,
        string $endpoint,
        array $requestParams,
        string $requestId
    ): Response
    {
        try {
            $response = Http::baseUrl($this->baseUrl)
                ->timeout($this->timeout)
                ->acceptJson()
                ->retry($this->retries)
                ->$httpVerb($endpoint, $requestParams);
        } catch (Throwable $previousException) {
            throw ReportingApiClientException::buildException(
                ReportingApiClient::PRE_RESPONSE_ERROR_CODE,
                $endpoint,
                $requestId,
                $previousException
            );
        }
        try {
            // throw if
            // response has client or server exception
            $response->throw();
            // or api errors
            if (isset($response['error'])) {
                throw new RequestException($response);
            }
        } catch (RequestException $previousException) {
            throw ReportingApiClientException::buildException(
                ReportingApiClient::RESPONSE_ERROR_CODE,
                $endpoint,
                $requestId,
                $previousException,
                $response->body()
            );
        }
        return $response;
    }

    public function listEnabledReports(): array
    {
        $enabled = collect(Config::get('reporting-api-client.reports'))->filter();
        return $enabled->keys()->toArray();
    }

    public static function buildRequestReportUrl(ReportUrlRequestData $requestData): string
    {
        return "/api/jobs/$requestData->job_id/url?request_id=$requestData->request_id&requester_id=$requestData->requester_id";
    }
}