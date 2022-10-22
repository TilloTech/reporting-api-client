<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;
use Tillo\ReportingApiClient\Traits\HasKebabEnumValues;

/**
 * @codeCoverageIgnore
 *
 * @method static self reward_cloud_monies_on_account()
 * @method static self reward_cloud_credit()
 * @method static self brand_monies_on_account()
 * @method static self brand_credit()
 * @method static self own_terms()
 */
class FinancialRelationship extends Enum
{
    use HasKebabEnumValues;
}