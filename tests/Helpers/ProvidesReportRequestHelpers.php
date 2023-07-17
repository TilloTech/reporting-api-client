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
            ReportName::finance_sales_reconciliation()->value => [
                FinanceSalesReconciliationHelper::class,
                ReportName::finance_sales_reconciliation()->value
            ],
            ReportName::finance_in_flight_sales_transactions()->value => [
                FinanceSalesReconciliationHelper::class,
                ReportName::finance_in_flight_sales_transactions()->value
            ],
        ];
    }

    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public function brandHubIntegratedReportRequestHelperProvider(): array
    {
        return [
            ReportName::agency_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::agency_sales_history()->value
            ],
            ReportName::brand_company_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::brand_company_sales_history()->value
            ],
            ReportName::brand_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::brand_sales_history()->value
            ],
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

    public function managementHubReportRequestHelperProvider(): array
    {
        return [
            ReportName::finance_sales_reconciliation()->value => [
                FinanceSalesReconciliationHelper::class,
                ReportName::finance_sales_reconciliation()->value
            ],
            ReportName::finance_in_flight_sales_transactions()->value => [
                FinanceSalesReconciliationHelper::class,
                ReportName::finance_in_flight_sales_transactions()->value
            ],
        ];
    }

    public function brandHubReportRequestHelperProvider(): array
    {
        return [
            ReportName::agency_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::agency_sales_history()->value
            ],
            ReportName::brand_company_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::brand_company_sales_history()->value
            ],
            ReportName::brand_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::brand_sales_history()->value
            ],
        ];
    }

    public function partnerHubReportRequestHelperProvider(): array
    {
        return [
            ReportName::partner_sales_history_detail()->value => [
                PartnerSalesHistoryHelper::class,
                ReportName::partner_sales_history_detail()->value
            ],
            ReportName::partner_sales_history_summary()->value => [
                PartnerSalesHistoryHelper::class,
                ReportName::partner_sales_history_summary()->value
            ],
        ];
    }

    public function hubUserReportRequestHelperProvider(): array
    {
        return [
            'mh-finance' => [
                ReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID,
                ReportHelper::TEST_DOUBLE_MH_FINANCE_START_DATE_TIME,
                ReportHelper::TEST_DOUBLE_MH_FINANCE_END_DATE_TIME,
                [
                    ReportName::finance_sales_reconciliation()->value,
                    ReportName::finance_in_flight_sales_transactions()->value
                ],
                FinanceSalesReconciliationHelper::class,
                null
            ],
            'bh-agency' => [
                ReportHelper::TEST_DOUBLE_BH_AGENCY_REQUESTER_ID,
                ReportHelper::TEST_DOUBLE_BH_AGENCY_START_DATE_TIME,
                ReportHelper::TEST_DOUBLE_BH_AGENCY_END_DATE_TIME,
                [
                    ReportName::agency_sales_history()->value,
                ],
                BrandSalesHistoryHelper::class,
                null
            ],
            'bh-brand-company' => [
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID,
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_START_DATE_TIME,
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_END_DATE_TIME,
                [
                    ReportName::brand_company_sales_history()->value,
                ],
                BrandSalesHistoryHelper::class,
                'created_at|ASC'
            ],
            'bh-brand' => [
                ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
                ReportHelper::TEST_DOUBLE_BH_BRAND_START_DATE_TIME,
                ReportHelper::TEST_DOUBLE_BH_BRAND_END_DATE_TIME,
                [
                    ReportName::brand_sales_history()->value
                ],
                BrandSalesHistoryHelper::class,
                'created_at|DESC'
            ],
        ];
    }
}