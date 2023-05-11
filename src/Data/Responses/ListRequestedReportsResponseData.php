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

    public static function from($payload): static
    {
        if (isset($payload['jobs']) && is_array($payload['jobs'])) {
            // filter out unknown report names
            $payload['jobs'] = collect($payload['jobs'])->filter(
                fn($item) => !is_null(ReportName::tryFrom($item['report_name'] ?? ''))
            );
        }
        return parent::from($payload);
    }
}