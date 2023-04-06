<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers\Reports\BrandTransferHistory;

use Faker\Provider\Uuid;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Data\Reports\BrandTransferHistory\FilterData;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;

class ReportHelper extends AbstractReportHelper
{
    public string $uuid;

    public function __construct(string $reportName)
    {
        $this->uuid = Uuid::uuid();
        parent::__construct($reportName);
    }

    public function spoofJobRequestMinimal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofJobFiltersMinimal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->localisation(),
                'column_flags' => $this->columnFlagsOff()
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
                'localisation' => $this->localisation(),
                'column_flags' => $this->columnFlagsOn()
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => self::TEST_DOUBLE_MH_FINANCE_REQUESTER_ID
        ]);
    }

    public function spoofJobFiltersMinimal(
       string $startDateTime = self::TEST_DOUBLE_BH_BRAND_START_DATE_TIME,
       string $endDateTime = self::TEST_DOUBLE_BH_BRAND_END_DATE_TIME
    ): FilterDataInterface {
        return FilterData::from(array_merge(
            $this->spoofRequiredProperties(),
            $this->spoofDateTimeRangeProperties($startDateTime, $endDateTime)
        ));
    }

    protected function spoofRequiredProperties(): array
    {
        return [
            'brand_or_brand_company_id' => 1,
            'is_brand_company' => true
        ];
    }

    public function spoofJobFiltersMaximal(): FilterDataInterface
    {
        return FilterData::from(array_merge(
            $this->spoofJobFiltersMinimal()->toArray(),
            $this->spoofOptionalProperties()
        ));
    }

    protected function spoofOptionalProperties(): array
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