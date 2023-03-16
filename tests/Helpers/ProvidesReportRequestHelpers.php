<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\BrandSalesHistory\ReportHelper as BrandSalesHistoryHelper;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\FinanceSalesReconciliation\ReportHelper as FinanceSalesReconciliationHelper;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\PartnerSalesHistory\ReportHelper as PartnerSalesHistoryHelper;

trait ProvidesReportRequestHelpers
{
    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public function integratedReportRequestHelperProvider(): array
    {
        return array_merge(
            $this->managementHubIntegratedReportRequestHelperProvider(),
            $this->brandHubIntegratedReportRequestHelperProvider(),
            $this->partnerHubIntegratedReportRequestHelperProvider()
        );
    }

    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public function managementHubIntegratedReportRequestHelperProvider(): array
    {
        return [
            ReportName::finance_sales_reconciliation()->value => [FinanceSalesReconciliationHelper::class],
            ReportName::finance_in_flight_sales_transactions()->value => [FinanceSalesReconciliationHelper::class],
        ];
    }

    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public function brandHubIntegratedReportRequestHelperProvider(): array
    {
        return [
            ReportName::agency_sales_history()->value => [BrandSalesHistoryHelper::class],
            ReportName::brand_company_sales_history()->value => [BrandSalesHistoryHelper::class],
            ReportName::brand_sales_history()->value => [BrandSalesHistoryHelper::class],
        ];
    }

    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public function partnerHubIntegratedReportRequestHelperProvider(): array
    {
        return [
        ];
    }

    public function reportRequestHelperProvider(): array
    {
        return array_merge(
            $this->managementHubReportRequestHelperProvider(),
            $this->brandHubReportRequestHelperProvider(),
            $this->partnerHubReportRequestHelperProvider()
        );
    }


    /**
     * @return array[]
     */
    public function managementHubReportRequestHelperProvider(): array
    {
        return [
            ReportName::finance_sales_reconciliation()->value => [FinanceSalesReconciliationHelper::class],
            ReportName::finance_in_flight_sales_transactions()->value => [FinanceSalesReconciliationHelper::class],
        ];
    }

    /**
     * @return array[]
     */
    public function brandHubReportRequestHelperProvider(): array
    {
        return [
            ReportName::agency_sales_history()->value => [BrandSalesHistoryHelper::class],
            ReportName::brand_company_sales_history()->value => [BrandSalesHistoryHelper::class],
            ReportName::brand_sales_history()->value => [BrandSalesHistoryHelper::class],
        ];
    }

    /**
     * @return array[]
     */
    public function partnerHubReportRequestHelperProvider(): array
    {
        return [
            ReportName::partner_sales_history_detail()->value => [PartnerSalesHistoryHelper::class],
            ReportName::partner_sales_history_summary()->value => [PartnerSalesHistoryHelper::class],
        ];
    }

    public function hubUserProvider(): array
    {
        return [
            'management' => [ReportingJobHelper::TEST_DOUBLE_MH_REQUESTER_ID, 2, [
                ReportName::finance_sales_reconciliation()->value,
                ReportName::finance_in_flight_sales_transactions()->value
            ]],
            'brand' => [ReportingJobHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID, 0, [
                ReportName::agency_sales_history()->value,
                ReportName::brand_company_sales_history()->value,
                ReportName::brand_sales_history()->value
            ]],
        ];
    }
}