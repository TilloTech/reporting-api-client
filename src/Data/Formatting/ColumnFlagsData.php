<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Formatting;

use Spatie\LaravelData\Data;

class ColumnFlagsData extends Data
{
    public function __construct(
        public bool $has_commercial_role,
        public bool|null $has_sectors,
        public bool|null $has_tags
    ) {
    }

}