<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Responses;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Tillo\ReportingApiClient\Data\RequestedReportData;
use Tillo\ReportingApiClient\Enums\ReportName;

class ListRequestedReportsResponseData extends Data
{
    public function __construct(
        public ?string $error,
        /** @var RequestedReportData[] */
        public DataCollection $jobs
    ) {
    }
}