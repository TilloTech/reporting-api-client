<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;

/**
 * @method static self Cancelled()
 * @method static self Processing()
 * @method static self Pending()
 * @method static self Requested()
 * @method static self Error()
 */
class SaleStatus extends Enum
{
    public static function fromString(string $value): self
    {
        return parent::from(ucfirst(strtolower($value)));
    }
}