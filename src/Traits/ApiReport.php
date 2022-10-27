<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Traits;

use Illuminate\Support\Facades\Config;
use Tillo\ReportingApiClient\Enums\ReportName;

trait ApiReport
{
    public function isApiReportEnabled(): bool
    {
        $reportName = $this->getReportingServiceReportName();
        $lookupReportNameConfig = Config::get("reporting-api-client.reports.$reportName");

        return is_null($lookupReportNameConfig)
            ? false
            : $lookupReportNameConfig;
    }

    /**
     *  Report files are stored in the cloud using following format
     *
     *   <report-engine=reporting|core>/<date>/<request-id>/<report-name>.<report-file_extension>
     *
     * eg reporting/2021-07-04/1c5824d4-f585-4e4c-a27d-9f17af157042/order_history_brand_agency.xsl
     */
    public function generateCloudFileName(
        string $reportEngine,
        string $dayYmd,
        string $reportRequestUuid,
        string $extension
    ): string
    {
        return sprintf('%s/%s/%s/%s.%s',
            $reportEngine,
            $dayYmd,
            $reportRequestUuid,
            $this->getReportingServiceReportName(),
            strtolower(trim($extension, '.'))
        );
    }

    // use snake_case for report names, as per reporting service's naming convention
    abstract public function getReportingServiceReportName(): ReportName;

}