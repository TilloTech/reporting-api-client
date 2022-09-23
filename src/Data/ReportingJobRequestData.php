<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data;

use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Interfaces\FilterData;

class ReportingJobRequestData extends Data
{
    public function __construct(
        #[Uuid]
        public string                        $report_request_id,
        #[In([
            'finance_sales_reconciliation',
            'partner_sales_history_detail',
            'partner_sales_history_summary',
            'agency_sales_history',
            'brand_company_sales_history',
            'brand_sales_history',
            'brand_transfer_history'
        ])]
        public string                               $report_name,
        #[In(['csv', 'xls', 'xlsx'])]
        public string                               $file_extension,
        public FilterData                           $filters,
        public FormattingData                       $formatting,
        public string                               $requester_id
    )
    {
    }
}