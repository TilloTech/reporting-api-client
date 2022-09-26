<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Formatting;

use Spatie\LaravelData\Data;

class LocalisationData extends Data
{
    public function __construct(
        public string $timezone,
        public string $date_format,
        public string $number_format
    )
    {
    }
}