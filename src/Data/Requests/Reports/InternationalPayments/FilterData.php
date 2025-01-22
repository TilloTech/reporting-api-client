<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\InternationalPayments;

use Carbon\Carbon;
use DateTime;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;

class FilterData extends RangedFilterData
{
    public function __construct(
        public DateTime $start_datetime,
        public DateTime $end_datetime,
        // optional
        public string|null $status,
    ) {
    }

    public static function from(mixed ...$data): static
    {
        $payload = $data[0];
        if (isset($payload['start_date'])) {
            $payload['start_datetime'] = Carbon::parse($payload['start_date'], 'UTC');
        }
        if (isset($payload['end_date'])) {
            $payload['end_datetime'] = Carbon::parse($payload['end_date'], 'UTC');
        }
        return parent::from($payload);
    }

}