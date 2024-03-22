<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers\Reports\FinanceSalesReconciliation;

use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Requests\Reports\FinanceSalesReconciliation\ColumnFlagsData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\ColumnFlagsDataInterface;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Data\Requests\Reports\FinanceSalesReconciliation\FilterData;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;

class ReportHelper extends AbstractReportHelper
{
    public function spoofJobRequestMinimal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofJobFiltersMinimal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->spoofLocalisation(),
                'column_flags' => $this->reportName === ReportName::finance_sales_reconciliation()
                    ? $this->spoofColumnFlags()
                    : null
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => self::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
        ]);
    }

    public function spoofJobRequestMaximal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofJobFiltersMaximal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->spoofLocalisation(),
                'column_flags' => $this->reportName === ReportName::finance_sales_reconciliation()
                    ? $this->spoofColumnFlags()
                    : null
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => self::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
        ]);
    }

    public function spoofJobFiltersMinimal(
        ?string $startDateTime = null,
        ?string $endDateTime = null
    ): FilterDataInterface {
        return FilterData::from(array_merge(
            $this->spoofRequiredProperties(),
            $this->spoofDateTimeRangeProperties()
        ));
    }

    protected function spoofRequiredProperties(): array
    {
        return [];
    }

    /**
     * financial_relationships simulates ALL_TILLO
     * transaction_types simulates ALL_DIGITAL
     *
     * @return FilterDataInterface
     */
    public function spoofJobFiltersMaximal(): FilterDataInterface
    {
        return FilterData::from(array_merge(
            $this->spoofJobFiltersMinimal()->toArray(),
            $this->spoofOptionalProperties(),
        ));
    }

    protected function spoofOptionalProperties(): array
    {
        return [
            'agency' => 'agency',
            'brand' => 'brand',
            'brand_company' => 'brand_company',
            'currency' => 'GBP',
            'source_pot_currency' => ['GBP'],
            'maximum_face_value' => '1000.00',
            'minimum_face_value' => '1.00',
            'partner' => 'partner',
            'processor' => 'processor',
            'financial_relationships' => [
                FinancialRelationship::reward_cloud_monies_on_account(),
                FinancialRelationship::reward_cloud_credit()
            ],
            'status' => SaleStatus::success(),
            'transaction_types' => [
                TransactionType::digital_issuance(),
                TransactionType::cancelled_digital_issuance(),
                TransactionType::digital_cash_out(),
                TransactionType::digital_top_up(),
            ]
        ];
    }

    public function spoofColumnFlags(bool $enabled = true): ColumnFlagsDataInterface
    {
        return ColumnFlagsData::from([
            'has_international_payments' => $enabled,
        ]);
    }
}