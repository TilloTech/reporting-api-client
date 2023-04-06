<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers\Reports\PartnerSalesHistory;

use Faker\Provider\Uuid;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\DeliveryMethod;
use Tillo\ReportingApiClient\Enums\DiscountType;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Data\Reports\PartnerSalesHistory\FilterData;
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
        string $startDateTime = self::TEST_DOUBLE_PH_PARTNER_START_DATE_TIME,
        string $endDateTime = self::TEST_DOUBLE_PH_PARTNER_END_DATE_TIME
    ): FilterDataInterface {
        return FilterData::from(array_merge(
            $this->spoofRequiredProperties(),
            $this->spoofDateTimeRangeProperties($startDateTime, $endDateTime)
        ));
    }

    public function spoofJobFiltersMaximal(): FilterDataInterface
    {
        $minimal = $this->spoofJobFiltersMinimal()->toArray();
        $maximal = array_merge($minimal, $this->spoofOptionalProperties());
        return FilterData::from($maximal);
    }

    protected function spoofRequiredProperties(): array
    {
        return [
            'partner_id' => 1,
            'currency' => 'GBP',
        ];
    }

    protected function spoofOptionalProperties(): array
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