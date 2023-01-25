<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;
use Tillo\ReportingApiClient\Traits\HasKebabCaseEnums;

/**
 * @codeCoverageIgnore
 *
 * @method static self finance_sales_reconciliation()
 * @method static self partner_sales_history_detail()
 * @method static self partner_sales_history_summary()
 * @method static self agency_sales_history()
 * @method static self brand_company_sales_history()
 * @method static self brand_sales_history()
 * @method static self brand_transfer_history()
 * @method static self finance_in_flight_sales_transactions()
 */
class ReportName extends Enum
{
    use HasKebabCaseEnums;
}