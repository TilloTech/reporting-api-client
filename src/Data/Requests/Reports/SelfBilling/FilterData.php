<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\SelfBilling;

use DateTime;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class FilterData extends Data implements FilterDataInterface
{
    public function __construct(
        // issued pair (must be provided together; at least one pair required)
        public DateTime|null $start_datetime = null,
        public DateTime|null $end_datetime = null,
        // period end pair (must be provided together; at least one pair required)
        public string|null   $min_period_end_date = null,
        public string|null   $max_period_end_date = null,
        // optional, no pairing constraint
        public string|null   $min_period_start_date = null,
        public string|null   $max_period_start_date = null,
    ) {
    }

    public static function from(mixed ...$data): static
    {
        $payload = $data[0];

        if (is_array($payload)) {
            foreach (['issued_start_datetime', 'issued_end_datetime', 'start_datetime', 'end_datetime'] as $key) {
                if (isset($payload[$key])) {
                    $keyMap = match($key) {
                        'issued_start_datetime' => 'start_datetime',
                        'issued_end_datetime' => 'end_datetime',
                        default => $key,
                    };
                    $payload[$keyMap] = RangedFilterData::normalizedDateTime($payload[$key]);
                }
            }
        }

        return parent::from($payload);
    }
}
