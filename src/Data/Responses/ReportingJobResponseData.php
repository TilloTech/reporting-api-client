<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Responses;

use Spatie\LaravelData\Data;

class ReportingJobResponseData extends Data
{
    public function __construct(
        public ?string $error,
        public int $job_id
    )
    {
    }
}