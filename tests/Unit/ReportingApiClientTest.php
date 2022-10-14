<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit;

use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\ReportingApiClient;
use Tillo\ReportingApiClient\ReportingApiClientServiceProvider;

class ReportingApiClientTest extends TestCase
{
    protected ReportingApiClient $client;

    public function setUp(): void
    {
        parent::setUp();
        $this->client = app(ReportingApiClient::class);
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
            ReportingApiClientServiceProvider::class,
        ];
    }

    protected function enableTwoReports($app): void
    {
        $expected = ['finance_sales_reconciliation', 'partner_sales_history_detail'];
        foreach ($expected as $reportName) {
            $app->config->set("reporting-api-client.reports.{$reportName}", true);
        }
        $disabledReportName = 'agency_sales_history';
        $app->config->set("reporting-api-client.reports.{$disabledReportName}", false);
    }

    /**
     * @test
     * @define-env enableTwoReports
     */
    public function it_lists_enabled_reports()
    {
        // given
        $expected = ['finance_sales_reconciliation', 'partner_sales_history_detail'];

        // when
        $actual = $this->client->listEnabledReports();
        // then
        $this->assertEquals($expected, $actual);
    }
}