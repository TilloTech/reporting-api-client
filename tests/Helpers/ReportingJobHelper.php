<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use JetBrains\PhpStorm\ArrayShape;
use Tillo\ReportingApiClient\Data\Formatting\ColumnFlagsData;
use Tillo\ReportingApiClient\Data\Formatting\LocalisationData;
use Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory\BaseFilterData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Responses\ReportingJobResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

abstract class ReportingJobHelper
{

    // user ids and date ranges for each hub

    // mh-finance
    public const TEST_DOUBLE_MH_FINANCE_REQUESTER_ID = '666666';
    public const TEST_DOUBLE_MH_FINANCE_START_DATE_TIME = '2023-03-17 00:00:00.000000';
    public const TEST_DOUBLE_MH_FINANCE_END_DATE_TIME = '2023-03-17 23:00:00.999999';

    // bh-agency
    public const TEST_DOUBLE_BH_AGENCY_REQUESTER_ID = '999999';
    public const TEST_DOUBLE_BH_AGENCY_START_DATE_TIME = '2023-03-17 00:00:00.000000';
    public const TEST_DOUBLE_BH_AGENCY_END_DATE_TIME = '2023-03-17 23:00:00.999999';

    // bh-brand-company
    public const TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID = '888888';
    public const TEST_DOUBLE_BH_BRAND_COMPANY_START_DATE_TIME = '2023-03-17 00:00:00.000000';
    public const TEST_DOUBLE_BH_BRAND_COMPANY_END_DATE_TIME = '2023-03-17 23:00:00.999999';

    // bh-brand
    public const TEST_DOUBLE_BH_BRAND_REQUESTER_ID = '777777';
    public const TEST_DOUBLE_BH_BRAND_START_DATE_TIME = '2023-03-17 00:00:00.000000';
    public const TEST_DOUBLE_BH_BRAND_END_DATE_TIME = '2023-03-17 23:00:00.999999';

    // ph-partner
    public const TEST_DOUBLE_PH_PARTNER_REQUESTER_ID = '555555';
    public const TEST_DOUBLE_PH_PARTNER_START_DATE_TIME = '2023-03-17 00:00:00.000000';
    public const TEST_DOUBLE_PH_PARTNER_END_DATE_TIME = '2023-03-17 23:00:00.999999';

    public ReportName $reportName;

    public function __construct(string $reportName)
    {
        $this->reportName = ReportName::from($reportName);
    }

    abstract public function spoofJobRequestMinimal(): ReportingJobRequestData;
    abstract public function spoofJobRequestMaximal(): ReportingJobRequestData;

    abstract public function spoofJobFiltersMinimal(): FilterDataInterface;
    abstract public function spoofJobFiltersMaximal(): FilterDataInterface;

    abstract protected function spoofRequiredProperties(): array;
    abstract protected function spoofOptionalProperties(): array;

    #[ArrayShape([
        'start_datetime' => "string",
        'end_datetime' => "string"
    ])]
    public function spoofDateTimeRangeProperties(
        string $startDateTime = self::TEST_DOUBLE_MH_FINANCE_START_DATE_TIME,
        string $endDateTime = self::TEST_DOUBLE_MH_FINANCE_END_DATE_TIME
    ): array
    {
        return [
            'start_datetime' => BaseFilterData::normalizedDateTime($startDateTime),
            'end_datetime' => BaseFilterData::normalizedDateTime($endDateTime)
        ];
    }

    protected function localisation(): LocalisationData
    {
        return LocalisationData::from([
            'timezone' => 'Europe/London',
            'date_format' => 'Y/m/d',
            'number_format' => ',.'
        ]);
    }

    protected function columnFlagsOff(): ColumnFlagsData
    {
        return ColumnFlagsData::from([
            'has_commercial_role' => false,
            'has_sectors' => false,
            'has_tags' => false
        ]);
    }

    protected function columnFlagsOn(): ColumnFlagsData
    {
        return ColumnFlagsData::from([
            'has_commercial_role' => true,
            'has_sectors' => true,
            'has_tags' => true
        ]);
    }

    public function jobResponse(): ReportingJobResponseData
    {
        return ReportingJobResponseData::from([
                'error' => null,
                'job_id' => 1,
        ]);
    }

    public static function testDoubles(): array
    {
        return [
            'management-hub' => [
                [
                    'requester_id' => '387',
                    'range' => ['2023-03-06 00:00:00.000000', '2023-03-06 23:00:00.999999'],
                    'reportNames' => [
                        ReportName::finance_sales_reconciliation()->value,
                        ReportName::finance_in_flight_sales_transactions()->value
                    ]
                ],
            ],
            'brand-hub' => [
                [
                    'requester_id' => '387',
                    'range' => ['2023-03-06 00:00:00.000000', '2023-03-06 23:00:00.999999'],
                    'reportNames' => [
                        ReportName::finance_sales_reconciliation()->value,
                        ReportName::finance_in_flight_sales_transactions()->value
                    ]

                ]

            ],
        ];
    }
}