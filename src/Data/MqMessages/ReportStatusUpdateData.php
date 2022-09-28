<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Data\MqMessages;

use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Enums\JobType;
use Tillo\ReportingApiClient\Enums\ReportStatus;

class ReportStatusUpdateData extends Data
{
    public function __construct(
        #[Uuid]
        public string           $id,
        #[WithCast(EnumCast::class, ReportStatus::class)]
        public ReportStatus     $status,
        #[WithCast(EnumCast::class, JobType::class)]
        public JobType          $job_type,
        #[Uuid]
        public string           $job_id,
        #[Uuid]
        public string           $user_id
    ){}
}