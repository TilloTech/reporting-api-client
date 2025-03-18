<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data;

use DateTime;
use Spatie\LaravelData\Attributes\Validation\Filled;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Casts\FiltersCast;
use Tillo\ReportingApiClient\Casts\ReportNameCast;
use Tillo\ReportingApiClient\Casts\ReportStatusCast;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandCompanyFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\BrandFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\FinanceSalesReconciliation\FilterData as FinanceFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\InternationalPayments\FilterData as InternationalPaymentsFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory\FilterData as PartnerFilterData;
use Tillo\ReportingApiClient\Data\Requests\Reports\Unknown\UnknownFilterData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class RequestedReportData extends Data
{
    public function __construct(
        #[Filled]
        public int                 $job_id,

        #[WithCast(ReportNameCast::class)]
        public ReportName          $report_name,

        #[WithCast(ReportStatusCast::class)]
        public ReportStatus        $status,

        #[In(['csv', 'xls', 'xlsx'])]
        public string              $file_extension,

        public DateTime            $created,

        #[WithCast(FiltersCast::class)]
        public FilterDataInterface $filters,

        public ?string             $scheduled_job_id
    ) {}
}