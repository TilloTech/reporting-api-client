<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Formatting;

use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\ColumnFlagsDataInterface;

class FormattingData extends Data
{
    public function __construct(
        public LocalisationData $localisation,
        public ?ColumnFlagsDataInterface $column_flags
    ) {
    }

    public static function from(mixed ...$data): static
    {
        $payload = $data[0];
        // ADR: for deeply nested DTOs, a peculiarity of spatie v1 package's DataFromSomethingResolver/DataFromArrayResolver
        // seems to cause a call to from where the payload is already the desired dto
        // This fix feels weird, but cannot find a neater way around it
        if ($payload instanceof static) {
            return $payload;
        }
        return parent::from($payload);
    }
}