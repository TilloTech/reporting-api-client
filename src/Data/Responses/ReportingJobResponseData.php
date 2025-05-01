<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Responses;

use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class ReportingJobResponseData extends Data
{
    public function __construct(
        public ?string $error,
        #[Required]
        public string $external_job_id,
    )
    {
    }
}