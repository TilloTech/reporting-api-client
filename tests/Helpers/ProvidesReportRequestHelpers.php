<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandCompanyFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\FinanceSalesReconciliation\FilterData as FinanceFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory\FilterData as PartnerFilterData;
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
    public static function integratedReportRequestHelperProvider(): array
    {
        return array_merge(
            static::managementHubIntegratedReportRequestHelperProvider(),
            static::brandHubIntegratedReportRequestHelperProvider(),
            static::partnerHubIntegratedReportRequestHelperProvider()
        );
    }

    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public static function managementHubIntegratedReportRequestHelperProvider(): array
    {
        return [
            ReportName::finance_sales_reconciliation()->value => [
                FinanceSalesReconciliationHelper::class,
                ReportName::finance_sales_reconciliation()->value,
                FinanceFilterData::class
            ],
            ReportName::finance_in_flight_sales_transactions()->value => [
                FinanceSalesReconciliationHelper::class,
                ReportName::finance_in_flight_sales_transactions()->value,
                FinanceFilterData::class
            ],
        ];
    }

    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public static function brandHubIntegratedReportRequestHelperProvider(): array
    {
        return [
            ReportName::agency_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::agency_sales_history()->value,
                BrandCompanyFilterData::class
            ],
            ReportName::brand_company_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::brand_company_sales_history()->value,
                BrandCompanyFilterData::class
            ],
            ReportName::brand_sales_history()->value => [
                BrandSalesHistoryHelper::class,
                ReportName::brand_sales_history()->value,
                BrandFilterData::class
            ],
        ];
    }

    /**
     * Integrated means api supports, and we have clients using it (ie core!)
     * @return array[]
     */
    public static function partnerHubIntegratedReportRequestHelperProvider(): array
    {
        return [
            ReportName::partner_sales_history_detail()->value => [
                PartnerSalesHistoryHelper::class,
                ReportName::partner_sales_history_detail()->value,
                PartnerFilterData::class
            ],
            ReportName::partner_sales_history_summary()->value => [
                PartnerSalesHistoryHelper::class,
                ReportName::partner_sales_history_summary()->value,
                PartnerFilterData::class
            ]
        ];
    }

    public static function reportRequestHelperProvider(): array
    {
        return array_merge(
            static::managementHubReportRequestHelperProvider(),
            static::brandHubReportRequestHelperProvider(),
            static::partnerHubReportRequestHelperProvider()
        );
    }

    public static function managementHubReportRequestHelperProvider(): array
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

    public static function brandHubReportRequestHelperProvider(): array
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

    public static function partnerHubReportRequestHelperProvider(): array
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

    public static function hubUserReportRequestHelperProvider(): array
    {
        return [
            'mh-finance' => [
                ReportHelper::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID,
                [
                    ReportName::finance_sales_reconciliation()->value,
                    ReportName::finance_in_flight_sales_transactions()->value
                ],
                FinanceSalesReconciliationHelper::class
            ],
            'bh-agency' => [
                ReportHelper::TEST_DOUBLE_BH_AGENCY_REQUESTER_ID,
                [
                    ReportName::agency_sales_history()->value,
                ],
                BrandSalesHistoryHelper::class
            ],
            'bh-brand-company' => [
                ReportHelper::TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID,
                [
                    ReportName::brand_company_sales_history()->value,
                ],
                BrandSalesHistoryHelper::class
            ],
            'bh-brand' => [
                ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
                [
                    ReportName::brand_sales_history()->value
                ],
                BrandSalesHistoryHelper::class
            ],
            'ph-partner-detail' => [
                ReportHelper::TEST_DOUBLE_PH_PARTNER_REQUESTER_ID,
                [
                    ReportName::partner_sales_history_detail()->value
                ],
                PartnerSalesHistoryHelper::class
            ],
            'ph-partner-summary' => [
                ReportHelper::TEST_DOUBLE_PH_PARTNER_REQUESTER_ID,
                [
                    ReportName::partner_sales_history_summary()->value
                ],
                PartnerSalesHistoryHelper::class
            ],
        ];
    }
}