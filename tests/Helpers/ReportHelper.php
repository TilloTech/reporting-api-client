<?php

namespace Tillo\ReportingApiClient\Tests\Helpers;

use JetBrains\PhpStorm\ArrayShape;
use Tillo\ReportingApiClient\Data\Formatting\LocalisationData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Responses\ReportingJobResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

interface ReportHelper
{
    // user ids and date ranges for each hub

    // mh-finance
    public const TEST_DOUBLE_MH_FINANCE_REQUESTER_ID = '666666';

    // note:    these date ranges are deliberately small to pluck just 2 test doubles
    //          for each integrated report in the test db
    public const TEST_DOUBLE_MH_FINANCE_START_DATE_TIME = '2023-07-11 09:19:00';
    public const TEST_DOUBLE_MH_FINANCE_END_DATE_TIME = '2023-07-11 09:21:59';

    // bh-agency
    public const TEST_DOUBLE_BH_AGENCY_REQUESTER_ID = '999999';
    public const TEST_DOUBLE_BH_AGENCY_START_DATE_TIME = '2023-07-11 09:19:00';
    public const TEST_DOUBLE_BH_AGENCY_END_DATE_TIME = '2023-07-11 09:22:59';

    // bh-brand-company
    public const TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID = '888888';
    public const TEST_DOUBLE_BH_BRAND_COMPANY_START_DATE_TIME = '2023-07-11 09:19:00';
    public const TEST_DOUBLE_BH_BRAND_COMPANY_END_DATE_TIME = '2023-07-11 09:24:24';

    // bh-brand
    public const TEST_DOUBLE_BH_BRAND_REQUESTER_ID = '777777';
    public const TEST_DOUBLE_BH_BRAND_START_DATE_TIME = '2023-07-11 09:19:00';
    public const TEST_DOUBLE_BH_BRAND_END_DATE_TIME = '2023-07-11 09:22:59';

    // ph-partner
    public const TEST_DOUBLE_PH_PARTNER_REQUESTER_ID = '555555';
    public const TEST_DOUBLE_PH_PARTNER_START_DATE_TIME = '2023-07-11 09:19:00';
    public const TEST_DOUBLE_PH_PARTNER_END_DATE_TIME = '2023-07-11 09:22:59';

    public function getReportName(): ReportName;
    public function getUuid(): string;

    public function spoofJobRequestMinimal(): ReportingJobRequestData;
    public function spoofJobRequestMaximal(): ReportingJobRequestData;

    public function spoofJobFiltersMinimal(): FilterDataInterface;
    public function spoofJobFiltersMaximal(): FilterDataInterface;

    #[ArrayShape([
        'start_datetime' => "string",
        'end_datetime' => "string"
    ])]
    public function spoofDateTimeRangeProperties(
        string $startDateTime = self::TEST_DOUBLE_MH_FINANCE_START_DATE_TIME,
        string $endDateTime = self::TEST_DOUBLE_MH_FINANCE_END_DATE_TIME
    ): array;

    public function spoofLocalisation(): LocalisationData;

    /**
     * This spoofs response dto for a client having requested a reporting job
     */
    public function spoofRequestedJobResponse(): ReportingJobResponseData;

    /**
     * This spoofs response data for an item in list-requested-reports response
     */
    public function spoofListRequestedJobArrayElement(int $jobId, bool $maximalFilters = true): array;

}