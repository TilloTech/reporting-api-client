<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use Exception;
use Faker\Provider\Uuid;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\DeliveryMethod;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Reports\BrandSalesHistory\BrandCompanyFilterData;
use Tillo\ReportingApiClient\Reports\BrandSalesHistory\BrandFilterData;

class BrandSalesHistoryHelper extends ReportingJobHelper
{
    public string $uuid;

    public function __construct(string $reportName)
    {
        $this->uuid = Uuid::uuid();
        parent::__construct($reportName);
    }

    public function spoofRequestMinimal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofFiltersMinimal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->localisation(),
                'column_flags' => $this->columnFlagsOff()
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => self::TEST_DOUBLE_MH_REQUESTER_ID
        ]);
    }

    public function spoofRequestMaximal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofFiltersMaximal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->localisation(),
                'column_flags' => $this->columnFlagsOn()
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => self::TEST_DOUBLE_MH_REQUESTER_ID
        ]);
    }

    protected function spoofFiltersMinimal(string $startDay = self::TEST_DOUBLE_REPRESENTATIVE_DAY,
                                           string $endDay = self::TEST_DOUBLE_REPRESENTATIVE_DAY): FilterDataInterface
    {
        $class = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value,
            ReportName::brand_company_sales_history()->value => BrandCompanyFilterData::class,
            ReportName::brand_sales_history()->value => BrandFilterData::class,
            default => throw new Exception("Unexpected match value: $this->reportName"),
        };
        return $class::from(array_merge(
            $this->spoofRequiredInputs(),
            $this->filtersDateTimeRange($startDay, $endDay)
        ));
    }

    protected function spoofRequiredInputs(): array
    {
        $defaults = [
            'currency' => 'GBP',
        ];
        $key = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value,
            ReportName::brand_company_sales_history()->value => 'brand_company_id',
            ReportName::brand_sales_history()->value => 'brand_id',
            default => throw new Exception("Unexpected match value: $this->reportName"),
        };
        $defaults[$key] = 1;
        return $defaults;
    }

    protected function spoofFiltersMaximal(): FilterDataInterface
    {
        $minimal = $this->spoofFiltersMinimal()->toArray();
        $maximal = array_merge($minimal, $this->spoofOptionalInputs());
        $class = match ($this->reportName->value) {
            ReportName::agency_sales_history()->value,
            ReportName::brand_company_sales_history()->value => BrandCompanyFilterData::class,
            ReportName::brand_sales_history()->value => BrandFilterData::class,
            default => throw new Exception("Unexpected match value: $this->reportName"),
        };
        return $class::from($maximal);
    }

    protected function spoofOptionalInputs(): array
    {
        return [
            'brand' => 'brand',
            'delivery_method' => DeliveryMethod::url(),
            'is_flash_sale' => true,
            'financial_relationships' => [
                FinancialRelationship::reward_cloud_monies_on_account(),
                FinancialRelationship::reward_cloud_credit()
            ],
            'sector' => 'sector',
            'tag' => 'tag',
            'transaction_types' => [TransactionType::digital_issuance()],
            'order_by' => 'brand',
            'order_direction' => 'ASC'
        ];
    }
}