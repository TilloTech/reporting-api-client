<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\BrandSalesHistory;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Reports\BrandSalesHistory\ColumnFlagsData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\BrandSalesHistory\ReportHelper;

class FormattingDataTest extends TestCase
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
        $helper = new ReportHelper(ReportName::brand_sales_history());
        $localisation = $helper->localisation();
        $columnFlags = $helper->columnFlags();
        $expected = [
            'localisation' => $localisation->toArray(),
            'column_flags' => [
                'has_commercial_role' => true,
            ]
        ];
        // when
        $actual = FormattingData::from([
            'localisation' => $localisation,
            'column_flags' => $columnFlags,
        ]);

        // then
        // no exceptions
        $this->assertEquals($expected, $actual->toArray());
    }

    /**
     * @test
     */
    public function it_builds_from_has_commercial_role_only()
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