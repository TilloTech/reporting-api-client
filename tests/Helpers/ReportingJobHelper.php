<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers;

use JetBrains\PhpStorm\ArrayShape;
use Tillo\ReportingApiClient\Data\Formatting\ColumnFlagsData;
use Tillo\ReportingApiClient\Data\Formatting\LocalisationData;
use Tillo\ReportingApiClient\Data\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\ReportingJobResponseData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Interfaces\FilterData;

abstract class ReportingJobHelper
{
    public ReportName $reportName;

    public function __construct(string $reportName)
    {
        $this->reportName = ReportName::from($reportName);
    }

    abstract public function spoofRequestMinimal(): ReportingJobRequestData;
    abstract public function spoofRequestMaximal(): ReportingJobRequestData;

    abstract protected function spoofFiltersMinimal(): FilterData;
    abstract protected function spoofFiltersMaximal(): FilterData;

    abstract protected function spoofRequiredInputs(): array;
    abstract protected function spoofOptionalInputs(): array;

    #[ArrayShape([
        'start_datetime' => "string",
        'end_datetime' => "string"
    ])]
    public function filtersDateTimeRange(): array
    {
        return [
            'start_datetime' => '2022-01-01 00:00:00',
            'end_datetime' => '2022-01-01 23:59:59'
        ];
    }

    #[ArrayShape([
        'start_datetime' => "string",
        'end_datetime' => "string"
    ])]
    public function filtersDateTimeRangeToday(): array
    {
        return [
            'start_datetime' => '2022-01-01 00:00:00',
            'end_datetime' => '2022-01-01 23:59:59'
        ];
    }

    #[ArrayShape([
        'start_datetime' => "string",
        'end_datetime' => "string"
    ])]
    public function filtersDateTimeRangeYesterday(): array
    {
        return [
            'start_datetime' => '2022-01-01 00:00:00',
            'end_datetime' => '2022-01-01 23:59:59'
        ];
    }

    #[ArrayShape([
        'start_datetime' => "string",
        'end_datetime' => "string"
    ])]
    public function filtersDateTimeRangeYesterdayAndToday(): array
    {
        return [
            'start_datetime' => '2022-01-01 00:00:00',
            'end_datetime' => '2022-01-01 23:59:59'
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