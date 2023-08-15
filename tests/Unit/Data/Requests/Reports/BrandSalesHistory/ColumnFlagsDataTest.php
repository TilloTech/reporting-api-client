<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\BrandSalesHistory;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Requests\Reports\BrandSalesHistory\ColumnFlagsData;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;

class ColumnFlagsDataTest extends TestCase
{
    use ConfiguresData;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $this->configureData($app);
    }

    /**
     * @test
     */
    public function it_builds_from_array()
    {
        // given
        $expected = [
            'has_commercial_role' => true,
        ];
        // when
        $actual = ColumnFlagsData::from([
            'has_commercial_role' => true,
        ]);

        // then
        // no exceptions
        $this->assertEquals($expected, $actual->toArray());
    }

}