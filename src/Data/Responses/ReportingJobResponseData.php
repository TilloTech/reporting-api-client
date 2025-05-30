<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Responses;

use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Data;
use Symfony\Contracts\Service\Attribute\Required;

class ReportingJobResponseData extends Data
{
    public function __construct(
        public ?string $error,
        #[Required]
        public string  $external_job_id,
    )
    {
    }
}