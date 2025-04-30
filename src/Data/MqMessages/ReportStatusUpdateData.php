<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Data\MqMessages;

use JsonException;
use Spatie\LaravelData\Attributes\Validation\Filled;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Casts\JobTypeCast;
use Tillo\ReportingApiClient\Casts\ReportNameCast;
use Tillo\ReportingApiClient\Casts\ReportStatusCast;
use Tillo\ReportingApiClient\Enums\JobType;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;

class ReportStatusUpdateData extends Data
{
    public function __construct(
        #[Uuid]
        public string           $id,

        #[WithCast(ReportStatusCast::class)]
        public ReportStatus     $status,

        #[WithCast(JobTypeCast::class)]
        public JobType          $job_type,

        #[Nullable]
        public ?string          $job_id,

        #[Filled]
        public string           $user_id,

        #[WithCast(ReportNameCast::class)]
        public ReportName       $report_name,

        #[Nullable]
        public ?string          $external_job_id,
    ){}

    /**
     * @throws JsonException
     */
    public static function fromAmqpMessageBody(string $body): static
    {
        $payload = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        return self::from($payload);
    }
}