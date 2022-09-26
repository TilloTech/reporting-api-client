<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Formatting;

use Spatie\LaravelData\Data;

class FormattingData extends Data
{
    public function __construct(
        public LocalisationData $localisation,
        public ?ColumnFlagsData $column_flags
    )
    {
    }
}