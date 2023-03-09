<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests;

use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class ReportingJobRequestData extends Data
{
    public function __construct(
        #[Uuid]
        public string              $request_id,
        public ReportName          $report_name,
        #[In(['csv', 'xls', 'xlsx'])]
        public string              $file_extension,
        public FilterDataInterface $filters,
        public FormattingData      $formatting,
        public string              $requester_id
    )
    {
    }
}