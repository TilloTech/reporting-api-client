<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests;

use DateTime;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Spatie\LaravelData\Data;

class ListRequestedReportsRequestData extends Data
{
    public function __construct(
        #[Uuid]
        public string   $request_id,
        public string   $requester_id,
        public DateTime $start_datetime,
        public DateTime $end_datetime,
        #[In(['created_at|ASC', 'created_at|DESC'])]
        public ?string $order_by = null,
        public ?int $pagination_index = 0,
    ) {
    }
}