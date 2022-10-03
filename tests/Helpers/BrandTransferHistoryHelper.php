<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use Faker\Provider\Uuid;
use Tillo\ReportingApiClient\Data\Filters\BrandTransferHistoryFilterData;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\SaleStatus;
use Tillo\ReportingApiClient\Interfaces\FilterData;

class BrandTransferHistoryHelper extends ReportingJobHelper
{
    public function requestMinimal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofFiltersMinimal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->localisation(),
                'column_flags' => $this->columnFlagsOff()
            ]),
            'file_extension' => 'csv',
            'report_request_id' => Uuid::uuid(),
            'requester_id' => '1'
        ]);
    }

    public function requestMaximal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofFiltersMaximal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->localisation(),
                'column_flags' => $this->columnFlagsOn()
            ]),
            'file_extension' => 'csv',
            'report_request_id' => Uuid::uuid(),
            'requester_id' => '1'
        ]);
    }

    public function spoofFiltersMinimal(): FilterData
    {
        return BrandTransferHistoryFilterData::from(array_merge([
                'brand_or_brand_company_id' => 1,
                'is_brand_company' => true
            ],
            $this->filtersDateTimeRange()
        ));
    }

    public function spoofFiltersMaximal(): FilterData
    {
        $minimal = $this->spoofFiltersMinimal()->toArray();
        $maximal = array_merge($minimal, [
            'partner' => 'partner',
            'financial_relationships' => [
                FinancialRelationship::reward_cloud_monies_on_account(),
                FinancialRelationship::reward_cloud_credit()
            ],
            'status' => SaleStatus::pending(),
            'reference_number' => Uuid::uuid(),
            'order_by' => 'partner',
            'order_direction' => 'ASC'
        ]);
        return BrandTransferHistoryFilterData::from($maximal);
    }

}