<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Enums;

use Spatie\Enum\Enum;
use Tillo\ReportingApiClient\Traits\HasKebabCaseEnums;

/**
 * @codeCoverageIgnore
 *
 * @method static self finance_sales_reconciliation()
 * @method static self finance_in_flight_sales_transactions()
 * @method static self agency_sales_history()
 * @method static self brand_company_sales_history()
 * @method static self brand_sales_history()
 * @method static self partner_sales_history_detail()
 * @method static self partner_sales_history_summary()
 * @method static self cross_month_sales_and_fulfilment()
 * @method static self sales_summary_by_month_for_sales_and_cos()
 * @method static self sales_summary_by_month_fee_invoicing()
 * @method static self finance_international_payments_fx_trade()
 * @method static self finance_international_payments_fx_trade_settlement()
 * @method static self finance_storefront_sales_reconciliation()
 * @method static self unredeemed_secure_links()
 * @method static self intercompany_sales()
 * @method static self self_billing()
 * @method static self managed_brand_sales_history_summary()
 * @method static self unknown()
 */
class ReportName extends Enum
{
    use HasKebabCaseEnums;
}