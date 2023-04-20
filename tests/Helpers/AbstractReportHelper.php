<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use Faker\Provider\Uuid;
use JetBrains\PhpStorm\ArrayShape;
use Tillo\ReportingApiClient\Data\Formatting\ColumnFlagsData;
use Tillo\ReportingApiClient\Data\Formatting\LocalisationData;
use Tillo\ReportingApiClient\Data\Reports\RangedFilterData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Responses\ReportingJobResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

abstract class AbstractReportHelper
{

    // user ids and date ranges for each hub

    // mh-finance
    public const TEST_DOUBLE_MH_FINANCE_REQUESTER_ID = '666666';

    // note:    this date range is deliberately small to pluck just 2 of each finance report
    //          from a busy day in the test doubles db
    public const TEST_DOUBLE_MH_FINANCE_START_DATE_TIME = '2023-03-22 15:49:00';
    public const TEST_DOUBLE_MH_FINANCE_END_DATE_TIME = '2023-03-22 15:56:59';

    // bh-agency
    public const TEST_DOUBLE_BH_AGENCY_REQUESTER_ID = '999999';
    public const TEST_DOUBLE_BH_AGENCY_START_DATE_TIME = '2023-03-17 00:00:00';
    public const TEST_DOUBLE_BH_AGENCY_END_DATE_TIME = '2023-03-17 23:59:59';

    // bh-brand-company
    public const TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID = '888888';
    public const TEST_DOUBLE_BH_BRAND_COMPANY_START_DATE_TIME = '2023-03-17 00:00:00';
    public const TEST_DOUBLE_BH_BRAND_COMPANY_END_DATE_TIME = '2023-03-17 23:59:59';

    // bh-brand
    public const TEST_DOUBLE_BH_BRAND_REQUESTER_ID = '777777';
    public const TEST_DOUBLE_BH_BRAND_START_DATE_TIME = '2023-03-17 00:00:00';
    public const TEST_DOUBLE_BH_BRAND_END_DATE_TIME = '2023-03-17 23:59:59';

    // ph-partner
    public const TEST_DOUBLE_PH_PARTNER_REQUESTER_ID = '555555';
    public const TEST_DOUBLE_PH_PARTNER_START_DATE_TIME = '2023-03-17 00:00:00';
    public const TEST_DOUBLE_PH_PARTNER_END_DATE_TIME = '2023-03-17 23:59:59';

    public ReportName $reportName;
    public string $uuid;

    public function __construct(string $reportName)
    {
        $this->reportName = ReportName::from($reportName);
        $this->uuid = Uuid::uuid();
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
            'start_datetime' => RangedFilterData::normalizedDateTime($startDateTime),
            'end_datetime' => RangedFilterData::normalizedDateTime($endDateTime)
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

    /**
     * This spoofs response dto for a client having requested a reporting job
     */
    public function spoofRequestedJobResponse(): ReportingJobResponseData
    {
        return ReportingJobResponseData::from([
                'error' => null,
                'job_id' => 1,
        ]);
    }

    /**
     * This spoofs response data for an item in list-requested-reports response
     */
    public function spoofListRequestedJobArrayElement(int $jobId, bool $maximalFilters = true): array
    {
        return [
            'job_id' => $jobId,
            'report_name' => $this->reportName->value,
            'status' => ReportStatus::processing()->value,
            'file_extension' => 'csv',
            'created' => '2023-03-01 01:02:03',
            'filters' => $maximalFilters ? $this->spoofJobFiltersMaximal() : $this->spoofJobFiltersMinimal(),
            'scheduled_job_id' => null,
        ];
    }
}