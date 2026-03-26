<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;

/**
 * @codeCoverageIgnore
 *
 * @method static self cancelled_digital_issuance()
 * @method static self cancelled_physical_activation()
 * @method static self cancelled_physical_top_up()
 * @method static self digital_issuance()
 * @method static self physical_activation()
 * @method static self physical_top_up()
 * @method static self balance_check()
 * @method static self digital_cash_out()
 * @method static self physical_cash_out()
 * @method static self link_balance_reduction()
 * @method static self link_balance_credit()
 * @method static self partner_breakage_allocation()
 * @method static self tillo_breakage_allocation()
 * @method static self digital_top_up()
 * @method static self partner_breakage_reversal()
 * @method static self tillo_breakage_reversal()
 */
class TransactionType extends Enum
{
}