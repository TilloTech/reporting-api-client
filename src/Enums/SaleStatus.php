<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;

/**
 * @method static self success()
 * @method static self cancelled()
 * @method static self processing()
 * @method static self pending()
 * @method static self requested()
 * @method static self error()
 */
class SaleStatus extends Enum
{
    public static function fromString(string $value): self
    {
        return parent::from(ucfirst(strtolower($value)));
    }
}