<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use JetBrains\PhpStorm\ArrayShape;
use Tillo\ReportingApiClient\Data\Formatting\ColumnFlagsData;
use Tillo\ReportingApiClient\Data\Formatting\LocalisationData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Responses\ReportingJobResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

abstract class ReportingJobHelper
{
    // dev environment has both analytics data and core data for this day
    const TEST_DOUBLE_REPRESENTATIVE_DAY = '2022-08-08';

    // a user id for each hub
    const TEST_DOUBLE_MH_REQUESTER_ID = '357';
    const TEST_DOUBLE_BH_BRAND_REQUESTER_ID = '387';

    const TEST_DOUBLE_START_DATE_TIME_FOR_LIST_REQUESTED_REPORTS = '2023-03-06 00:00:00.000000';
    const TEST_DOUBLE_END_DATE_TIME_FOR_LIST_REQUESTED_REPORTS = '2023-03-06 23:00:00.999999';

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
        string $startDay = self::TEST_DOUBLE_REPRESENTATIVE_DAY,
        string $endDay = self::TEST_DOUBLE_REPRESENTATIVE_DAY
    ): array
    {
        return [
            'start_datetime' => "$startDay 00:00:00.000000",
            'end_datetime' => "$endDay 23:59:59.999999"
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
}