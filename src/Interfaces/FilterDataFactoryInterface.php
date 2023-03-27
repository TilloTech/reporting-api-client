<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Interfaces;

interface FilterDataFactoryInterface
{
    public function toFilterData(): FilterDataInterface;
}