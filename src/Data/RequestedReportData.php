<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data;

use DateTime;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Casts\FiltersCast;
use Tillo\ReportingApiClient\Casts\ReportNameCast;
use Tillo\ReportingApiClient\Casts\ReportStatusCast;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class RequestedReportData extends Data
{
    public function __construct(
        #[WithCast(ReportNameCast::class)]
        public ReportName          $report_name,

        #[MapInputName('report_name')]
        public string              $report_type,

        #[WithCast(ReportStatusCast::class)]
        public ReportStatus        $status,

        #[In(['csv', 'xls', 'xlsx'])]
        public string              $file_extension,

        public DateTime            $created,

        #[WithCast(FiltersCast::class)]
        public FilterDataInterface $filters,

        public ?string             $scheduled_job_id,

        #[Required]
        public string              $external_job_id,
    ) {}
}