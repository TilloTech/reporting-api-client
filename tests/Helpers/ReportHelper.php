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

    // bh-agency
    public const TEST_DOUBLE_BH_AGENCY_REQUESTER_ID = '999999';

    // bh-brand-company
    public const TEST_DOUBLE_BH_BRAND_COMPANY_REQUESTER_ID = '888888';

    // bh-brand
    public const TEST_DOUBLE_BH_BRAND_REQUESTER_ID = '777777';

    // ph-partner
    public const TEST_DOUBLE_PH_PARTNER_REQUESTER_ID = '555555';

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
        ?string $startDateTime = null,
        ?string $endDateTime = null
    ): array;

    public function spoofLocalisation(): LocalisationData;

    /**
     * This spoofs response dto for a client having requested a reporting job
     */
    public function spoofRequestedJobResponse(): ReportingJobResponseData;

    /**
     * This spoofs response data for an item in list-requested-reports response
     */
    public function spoofListRequestedJobArrayElement(string $externalJobId, bool $maximalFilters = true): array;

}