<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;
use Tillo\ReportingApiClient\Traits\HasKebabEnumValues;

/**
 * @codeCoverageIgnore
 *
 * @method static self ad_hoc()
 * @method static self scheduled()
 */
class JobType extends Enum
{
    use HasKebabEnumValues;
}