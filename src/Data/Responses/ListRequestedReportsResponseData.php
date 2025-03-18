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

    public static function from(mixed ...$data): static
    {
        $payload = $data[0];
        if (isset($payload['jobs']) && is_array($payload['jobs'])) {
            // filter out unknown report names that don't have start and end datetime filters
            $payload['jobs'] = collect($payload['jobs'])->filter(fn ($item) =>
                !is_null(ReportName::tryFrom($item['report_name']))
                || (isset($item['filters']['start_datetime']) && isset($item['filters']['end_datetime']))
            );
        }

        return parent::from($payload);
    }
}