<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient;

use Exception;
use Throwable;

class ReportingApiClientException extends Exception
{
    public static function buildException(
        int        $code,
        string     $endpoint,
        ?string     $requestId,
        ?Throwable $previousException,
        ?string    $responseBody = null
    ): self
    {
        $message = self::prepareMessage($requestId, $endpoint, $responseBody);
        return new ReportingApiClientException(
            $message,
            $code,
            $previousException
        );
    }

    public static function prepareMessage(?string $requestId, string $endpoint, ?string $responseBody): string
    {
        $message = "Request {$requestId} failed to reporting-api endpoint {$endpoint}.";
        return is_null($responseBody)
            ? $message
            : "{$message}\n{$responseBody}\n";
    }
}