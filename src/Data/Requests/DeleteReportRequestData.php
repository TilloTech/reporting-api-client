<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests;

use Spatie\LaravelData\Attributes\Validation\Filled;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Data;

class DeleteReportRequestData extends Data
{
    public function __construct(
        #[Nullable]
        public ?string $job_id,
        #[Uuid]
        public string $request_id,
        public string $requester_id,
        #[Nullable]
        public ?string $external_job_id,
    ) {
    }
}