<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;


use Spatie\Enum\Enum;
use Tillo\ReportingApiClient\Traits\HasKebabEnumValues;

/**
 * @codeCoverageIgnore
 *
 * @method static self code()
 * @method static self email()
 * @method static self expiring_url()
 * @method static self url()
 * @method static self wrapped()
 */
class DeliveryMethod extends Enum
{
    use HasKebabEnumValues;
}