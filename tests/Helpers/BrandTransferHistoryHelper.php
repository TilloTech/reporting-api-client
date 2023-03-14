<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use Faker\Provider\Uuid;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Reports\BrandTransferHistory\FilterData;

class BrandTransferHistoryHelper extends ReportingJobHelper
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

    public function spoofFiltersMinimal(string $startDay = self::TEST_DOUBLE_REPRESENTATIVE_DAY,
                                        string $endDay = self::TEST_DOUBLE_REPRESENTATIVE_DAY): FilterDataInterface
    {
        return FilterData::from(array_merge(
            $this->spoofRequiredInputs(),
            $this->filtersDateTimeRange($startDay, $endDay)
        ));
    }

    protected function spoofRequiredInputs(): array
    {
        return [
            'brand_or_brand_company_id' => 1,
            'is_brand_company' => true
        ];
    }

    public function spoofFiltersMaximal(): FilterDataInterface
    {
        return FilterData::from(array_merge(
            $this->spoofFiltersMinimal()->toArray(),
            $this->spoofOptionalInputs()
        ));
    }

    protected function spoofOptionalInputs(): array
    {
        return [
            'partner' => 'partner',
            'financial_relationships' => [
                FinancialRelationship::reward_cloud_monies_on_account(),
                FinancialRelationship::reward_cloud_credit()
            ],
            'status' => SaleStatus::pending(),
            'reference_number' => $this->uuid,
            'order_by' => 'partner',
            'order_direction' => 'ASC'
        ];
    }
}