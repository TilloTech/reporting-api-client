<?php

namespace Tillo\ReportingApiClient\Tests\Unit;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Tests\Helpers\DummyFilterDataFactory;

class FilterDataFactoryTest  extends TestCase
{
    /**
     * @test
     */
    public function it_builds_filter_data()
    {
        // given
        $factory = new DummyFilterDataFactory();
        // when
        $instance = $factory->toFilterData();
        //then
        $this->assertInstanceOf(FilterDataInterface::class, $instance);
    }
}