<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\PartnerSalesHistory;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\PartnerSalesHistory\ReportHelper;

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
    public function it_builds_detail_from_array()
    {
        // given
        $helper = new ReportHelper(ReportName::partner_sales_history_detail());
        $localisation = $helper->spoofLocalisation();
        $columnFlags = $helper->spoofColumnFlags();

        $expected = [
            'localisation' => $localisation->toArray(),
            'column_flags' => $columnFlags->toArray()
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
    public function it_builds_summary_from_array()
    {
        // given
        $helper = new ReportHelper(ReportName::partner_sales_history_summary());
        $localisation = $helper->spoofLocalisation();

        $expected = [
            'localisation' => $localisation->toArray(),
            'column_flags' => null
        ];

        // when
        $actual = FormattingData::from([
            'localisation' => $localisation,
            'column_flags' => null,
        ]);

        // then
        // no exceptions
        $this->assertEquals($expected, $actual->toArray());
    }

}