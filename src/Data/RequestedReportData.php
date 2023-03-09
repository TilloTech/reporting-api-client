<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data;

use DateTime;
use Spatie\LaravelData\Attributes\Validation\Filled;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Casts\FilterDataCast;
use Tillo\ReportingApiClient\Casts\ReportNameCast;
use Tillo\ReportingApiClient\Casts\ReportStatusCast;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class RequestedReportData extends Data
{
    public function __construct(
        #[Filled]
        public string              $job_id,
        #[WithCast(ReportNameCast::class)]
        public ReportName          $report_name,
        #[WithCast(ReportStatusCast::class)]
        public ReportStatus        $status,
        #[In(['csv', 'xls', 'xlsx'])]
        public string              $file_extension,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d H:i:s')]
        public DateTime            $created,
        #[WithCast(FilterDataCast::class)]
        public FilterDataInterface $filters,
        public ?string             $scheduled_job_id
    )
    {
    }
}