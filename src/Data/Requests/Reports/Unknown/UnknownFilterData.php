<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\Unknown;

use DateTime;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Casts\SaleStatusCast;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class UnknownFilterData extends Data implements FilterDataInterface
{
    public function __construct(
        public array                $filters,
    ) {}

    public static function from($payload): static
    {
        return parent::from(['filters' => $payload]);
    }
}