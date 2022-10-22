<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;

/**
 * @codeCoverageIgnore
 *
 * @method static self success()
 * @method static self cancelled()
 * @method static self processing()
 * @method static self pending()
 * @method static self requested()
 * @method static self error()
 */
class SaleStatus extends Enum
{
}