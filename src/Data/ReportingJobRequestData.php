<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data;

use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Interfaces\FilterData;

class ReportingJobRequestData extends Data
{
    public function __construct(
        #[Uuid]
        public string                        $report_request_id,
        public ReportName                    $report_name,
        #[In(['csv', 'xls', 'xlsx'])]
        public string                        $file_extension,
        public FilterData                    $filters,
        public FormattingData                $formatting,
        public string                        $requester_id
    )
    {
    }
}