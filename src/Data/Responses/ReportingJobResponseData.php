<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Responses;

use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Data;

class ReportingJobResponseData extends Data
{
    public function __construct(
        public ?string $error,
        #[Nullable]
        public ?int $job_id,
        #[Nullable]
        public ?string $external_job_id,
    )
    {
    }
}