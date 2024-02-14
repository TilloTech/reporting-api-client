<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers\Reports\BrandSalesHistory;

use Exception;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\ColumnFlagsData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\ColumnFlagsDataInterface;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandCompanyFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandFilterData;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;

class ReportHelper extends AbstractReportHelper
{
    public function spoofJobRequestMinimal(): ReportingJobRequestData
    {
        $formattingData = FormattingData::from([
            'localisation' => $this->spoofLocalisation(),
            'column_flags' => $this->spoofColumnFlags(false)
        ]);
        $filters = $this->spoofJobFiltersMinimal();
        $requester_id = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value => self::TEST_DOUBLE_BH_AGENCY_REQUESTER_ID,
            ReportName::brand_company_sales_history()->value => self::TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID,
            ReportName::brand_sales_history()->value => self::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
            default => throw new Exception("Unexpected match value: {$this->reportName->value}"),
        };
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $filters,
            'formatting' => $formattingData,
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => $requester_id
        ]);
    }

    public function spoofJobRequestMaximal(): ReportingJobRequestData
    {
        $requester_id = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value => self::TEST_DOUBLE_BH_AGENCY_REQUESTER_ID,
            ReportName::brand_company_sales_history()->value => self::TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID,
            ReportName::brand_sales_history()->value => self::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
            default => throw new Exception("Unexpected match value: {$this->reportName->value}"),
        };
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofJobFiltersMaximal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->spoofLocalisation(),
                'column_flags' => $this->spoofColumnFlags()
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => $requester_id
        ]);
    }

    public function spoofJobFiltersMinimal(): FilterDataInterface
    {
        $class = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value, ReportName::brand_company_sales_history()->value => BrandCompanyFilterData::class,
            ReportName::brand_sales_history()->value => BrandFilterData::class,
            default => throw new Exception("Unexpected match value: {$this->reportName->value}"),
        };

        // null/All has to exclude internal transaction types
        $allDigital = [
            TransactionType::digital_issuance(),
            TransactionType::cancelled_digital_issuance(),
            TransactionType::digital_cash_out(),
            TransactionType::digital_top_up(),
        ];
        $allPhysical = [
            TransactionType::physical_activation(),
            TransactionType::physical_top_up(),
            TransactionType::cancelled_physical_activation(),
            TransactionType::cancelled_physical_top_up(),
            TransactionType::physical_cash_out(),
        ];
        $onlyExternalTransactionTypes = [
            'transaction_types' => array_merge($allDigital, $allPhysical)
        ];
        /** @noinspection PhpUndefinedMethodInspection */
        return $class::from(array_merge(
            $this->spoofRequiredProperties(),
            $this->spoofDateTimeRangeProperties(),
            $onlyExternalTransactionTypes
        ));
    }

    protected function spoofRequiredProperties(): array
    {
        $defaults = [
            'currency' => 'GBP',
        ];
        $key = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value,
            ReportName::brand_company_sales_history()->value => 'brand_company_id',
            ReportName::brand_sales_history()->value => 'brand_id',
            default => throw new Exception("Unexpected match value: {$this->reportName->value}"),
        };
        $defaults[$key] = 1;
        return $defaults;
    }

    public function spoofJobFiltersMaximal(): FilterDataInterface
    {
        $minimal = $this->spoofJobFiltersMinimal()->toArray();
        $maximal = array_merge($minimal, $this->spoofOptionalProperties());
        $class = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value,
            ReportName::brand_company_sales_history()->value => BrandCompanyFilterData::class,
            ReportName::brand_sales_history()->value => BrandFilterData::class,
            default => throw new Exception("Unexpected match value: $this->reportName"),
        };
        /** @noinspection PhpUndefinedMethodInspection */
        return $class::from($maximal);
    }

    protected function spoofOptionalProperties(): array
    {
        $common = [
            'partner' => 'partner',
            'is_flash_sale' => true,
            'financial_relationships' => [
                FinancialRelationship::reward_cloud_monies_on_account(),
                FinancialRelationship::reward_cloud_credit()
            ],
            'transaction_types' => [
                TransactionType::digital_issuance(),
                TransactionType::cancelled_digital_issuance(),
                TransactionType::digital_cash_out(),
                TransactionType::digital_top_up()
            ],
        ];
        if ($this->reportName->equals(ReportName::brand_sales_history())) {
            return $common;
        }
        $common['brand'] = 'brand';
        return $common;
    }

    public function spoofColumnFlags(bool $enabled = true): ColumnFlagsDataInterface
    {
        return ColumnFlagsData::from([
            'has_commercial_role' => $enabled,
        ]);
    }
}