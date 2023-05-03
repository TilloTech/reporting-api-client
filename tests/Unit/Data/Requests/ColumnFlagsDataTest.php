<?php

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Formatting\ColumnFlagsData;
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
            'has_sectors' => true,
            'has_tags' => true
        ];
        // when
        $actual = ColumnFlagsData::from([
            'has_commercial_role' => true,
            'has_sectors' => true,
            'has_tags' => true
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
            'has_sectors' => null,
            'has_tags' => null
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