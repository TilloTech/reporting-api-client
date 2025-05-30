<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use Carbon\Carbon;
use Faker\Provider\Uuid;
use Illuminate\Support\Facades\Config;
use JetBrains\PhpStorm\ArrayShape;
use Tillo\ReportingApiClient\Data\Formatting\LocalisationData;
use Tillo\ReportingApiClient\Data\Requests\Reports\RangedFilterData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Responses\ReportingJobResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\ReportingApiClient;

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
        ?string $startDateTime = null,
        ?string $endDateTime = null
    ): array
    {
        $startDateTime = $startDateTime ?? self::fixtureStartDateTime();
        $endDateTime = $endDateTime ?? self::fixtureEndDateTime();
        return [
            'start_datetime' => RangedFilterData::normalizedDateTime($startDateTime),
            'end_datetime' => RangedFilterData::normalizedDateTime($endDateTime)
        ];
    }

    public function spoofLocalisation(): LocalisationData
    {
        return LocalisationData::from([
            'timezone' => 'Europe/London',
            'date_format' => 'Y/m/d',
            'number_format' => ',.'
        ]);
    }

    /**
     * This spoofs response dto for a client having requested a reporting job
     */
    public function spoofRequestedJobResponse(): ReportingJobResponseData
    {
        return ReportingJobResponseData::from([
                'error' => null,
                'external_job_id' => $this->uuid,
        ]);
    }

    /**
     * This spoofs response data for an item in list-requested-reports response
     */
    public function spoofListRequestedJobArrayElement(string $externalJobId, bool $maximalFilters = true): array
    {
        $filters = ($maximalFilters ? $this->spoofJobFiltersMaximal() : $this->spoofJobFiltersMinimal())->toArray();
        return [
            'external_job_id' => $externalJobId,
            'report_name' => $this->reportName->value,
            'status' => ReportStatus::processing()->value,
            'file_extension' => 'csv',
            'created' => '2023-03-01 01:02:03',
            'filters' => $filters,
            'scheduled_job_id' => null,
        ];
    }

    public static function fixtureStartDateTime(): string
    {
        return Carbon::parse(ReportingApiClient::REPORTING_SERVICE_EPOCH)->format(Config::get('data.date_format'));
    }

    public static function fixtureEndDateTime(): string
    {
        return Carbon::parse(ReportingApiClient::REPORTING_SERVICE_EPOCH . '00:00:01')->format(Config::get('data.date_format'));
    }
}