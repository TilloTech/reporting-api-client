<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;
use Tillo\ReportingApiClient\Traits\HasKebabEnumValues;

/**
 * @codeCoverageIgnore
 *
 * @method static self standard()
 * @method static self promotional_discount()
 */
class DiscountType extends Enum
{
    use HasKebabEnumValues;
}