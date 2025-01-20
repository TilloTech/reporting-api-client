<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Data\Requests\Reports\Unknown;

use Illuminate\Support\Carbon;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

class UnknownFilterData extends Data implements FilterDataInterface
{
    private array $data;
    public function __construct(public ?array $filters)
    {
        foreach ($filters as $filter => $value) {
            $this->{$filter} = match ($filter) {
                'start_datetime',
                'end_datetime' => Carbon::parse($value)->toDateTime(),
                default => $value,
            };

            $this->data[$filter] = $this->{$filter};
        }

        unset($this->filters);
    }
    public static function from(mixed ...$payload): static
    {
        return parent::from(['filters' => $payload[0]]);
    }

    public function toArray(): array
    {
        return $this->data;
    }

    public function all(): array
    {
        return $this->data;
    }
}