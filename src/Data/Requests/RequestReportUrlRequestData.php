<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests;

use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Data;

class RequestReportUrlRequestData extends Data
{
    public function __construct(
        #[Uuid]
        public string   $request_id,
        #[Nullable]
        public ?string   $job_id,
        public string   $requester_id,
        #[Nullable]
        public ?string  $external_job_id,
    ) {
    }
}