<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use Tillo\ReportingApiClient\Enums\ReportName;

trait ProvidesRequestHelpers
{
    public function integratedRequestHelperProvider(): array
    {
        return [
            ReportName::finance_sales_reconciliation()->value => [FinanceSalesReconciliationHelper::class],
            ReportName::brand_transfer_history()->value => [BrandTransferHistoryHelper::class],
            ReportName::partner_sales_history_detail()->value => [PartnerSalesHistoryHelper::class],
        ];
    }

    public function requestHelperProvider(): array
    {
        return [
            ReportName::finance_sales_reconciliation()->value => [FinanceSalesReconciliationHelper::class],
            ReportName::agency_sales_history()->value => [BrandSalesHistoryHelper::class],
            ReportName::brand_company_sales_history()->value => [BrandSalesHistoryHelper::class],
            ReportName::brand_sales_history()->value => [BrandSalesHistoryHelper::class],
            ReportName::brand_transfer_history()->value => [BrandTransferHistoryHelper::class],
            ReportName::partner_sales_history_detail()->value => [PartnerSalesHistoryHelper::class],
            ReportName::partner_sales_history_summary()->value => [PartnerSalesHistoryHelper::class],
        ];
    }
}