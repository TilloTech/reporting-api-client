<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data;

use Spatie\LaravelData\Data;

class ReportUrlResponseData extends Data
{
    public function __construct(
        public ?string $error,
        public string $url
    )
    {
    }
}