<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;

/**
 * @codeCoverageIgnore
 *
 * @method static self received()
 * @method static self queueing()
 * @method static self processing()
 * @method static self exporting()
 * @method static self uploading()
 * @method static self completed()
 * @method static self failed()

 * @method static self cancelled()

 */
class ReportStatus extends Enum
{
}