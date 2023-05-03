<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Formatting;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Lazy;

class ColumnFlagsData extends Data
{
    public function __construct(
        public bool $has_commercial_role,
        public Lazy|bool $has_sectors,
        public Lazy|bool $has_tags
    ) {
    }

    public static function from($payload): static
    {
        return new self(
            $payload['has_commercial_role'],
            Lazy::create(fn() => $payload['has_sectors'] ?? false),
            Lazy::create(fn() => $payload['has_tags'] ?? false)
        );
    }
}