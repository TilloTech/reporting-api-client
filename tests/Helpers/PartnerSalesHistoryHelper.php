<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use Faker\Provider\Uuid;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\DeliveryMethod;
use Tillo\ReportingApiClient\Enums\DiscountType;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Reports\PartnerSalesHistory\FilterData;

class PartnerSalesHistoryHelper extends ReportingJobHelper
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

    public function spoofFiltersMaximal(): FilterDataInterface
    {
        $minimal = $this->spoofFiltersMinimal()->toArray();
        $maximal = array_merge($minimal, $this->spoofOptionalInputs());
        return FilterData::from($maximal);
    }

    protected function spoofRequiredInputs(): array
    {
        return [
            'partner_id' => 1,
            'currency' => 'GBP',
        ];
    }

    protected function spoofOptionalInputs(): array
    {
        return [
            'brand' => 'brand',
            'delivery_method' => DeliveryMethod::url(),
            'discount_type' => DiscountType::standard(),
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