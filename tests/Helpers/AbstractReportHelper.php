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

abstract class AbstractReportHelper implements ReportHelper
{

    protected ReportName $reportName;
    protected string $uuid;

    public function __construct(string $reportName)
    {
        $this->reportName = ReportName::from($reportName);
        $this->uuid = Uuid::uuid();
    }

    public function getReportName(): ReportName
    {
        return $this->reportName;
    }

    public function getUuid(): string
    {
        return $this->uuid;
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

    public function localisation(): LocalisationData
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