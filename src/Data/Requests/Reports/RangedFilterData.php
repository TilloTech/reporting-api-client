<?php

namespace Tillo\ReportingApiClient\Data\Requests\Reports;

use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Spatie\LaravelData\Data;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;

abstract class RangedFilterData extends Data implements FilterDataInterface
{

    public static function from(mixed ...$data): static
    {
        $payload = $data[0];
        if (is_array($payload)){
            foreach (['start_datetime', 'end_datetime'] as $key){
                $payload[$key] = self::normalizedDateTime($payload[$key]);
            }
        }
        return parent::from($payload);
    }

    /**
     * DateTimes can be returned from api with or without micro time ie either
     *      Y-m-d H:i:s
     *  or
     *      Y-m-d H:i:s.u
     * This method normalizes either to the package date format
     *
     * @param string $rawDateTime
     * @return string
     */
    public static function normalizedDateTime(string $rawDateTime): string
    {
        $format = Config::get('data.date_format');
        $date = Carbon::parse($rawDateTime);
        return $date->format($format);
    }
}