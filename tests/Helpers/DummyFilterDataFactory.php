<?php

namespace Tillo\ReportingApiClient\Tests\Helpers;

use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Interfaces\FilterDataFactoryInterface;

class DummyFilterDataFactory implements FilterDataFactoryInterface
{

    public function toFilterData(): FilterDataInterface
    {
        return new DummyFilterData();
    }
}