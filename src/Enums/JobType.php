<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;
use Tillo\ReportingApiClient\Traits\HasKebabEnumValues;

/**
 * @method static self adhoc()
 * @method static self scheduled()
 */
class JobType extends Enum
{
    use HasKebabEnumValues;
}