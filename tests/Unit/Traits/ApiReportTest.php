<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Traits;

use Faker\Provider\Uuid;
use Illuminate\Support\Facades\Config;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Traits\ApiReport;

class ApiReportTest extends TestCase
{
    /**
     * @test
     */
     public function it_reports_enabled_or_disabled()
     {
         // given
         $mock = $this->mockTrait();

         //when
         $reportName = $mock->getReportingServiceReportName();

         //then
         $this->assertNull(Config::get("reporting-api-client.reports.$reportName"));
         $this->assertFalse($mock->isApiReportEnabled());

         //when
         Config::set("reporting-api-client.reports.$reportName", false);
         //then
         $this->assertFalse($mock->isApiReportEnabled());

         //when
         Config::set("reporting-api-client.reports.$reportName", true);
         //then
         $this->assertTrue($mock->isApiReportEnabled());
     }

    /**
     * @test
     */
     public function it_has_an_enum_name()
     {
         // given
         $mock = $this->mockTrait();

         //when
         $reportName = $mock->getReportingServiceReportName();

         //then
         $this->assertInstanceOf(ReportName::class, $reportName);
     }

    /**
     * @test
     * @dataProvider extensionProvider
     */
    public function it_formats_cloud_report_file_name_with_normalized_extension(string $extension)
    {
        // given
        $mock = $this->mockTrait();

        $reportEngine = 'reporting';
        $dayYmd = '2022-06-30';
        $reportRequestUuid = Uuid::uuid();
        $reportName = $mock->getReportingServiceReportName();
        $expected = sprintf('%s/%s/%s/%s.%s',
            $reportEngine,
            $dayYmd,
            $reportRequestUuid,
            $reportName,
            'csv'
        );
        // when
        $cloudFileName = $mock->generateCloudFileName(
            $reportEngine,
            $dayYmd,
            $reportRequestUuid,
            $extension
        );
        //then
        $this->assertEquals($expected, $cloudFileName);
    }

    public function extensionProvider(): array
    {
        return [
            ['csv'],
            ['CSV'],
            ['.csv']
        ];
    }

    protected function mockTrait(): MockObject
    {
        $mock = $this->getMockForTrait(ApiReport::class);
        $mock->expects($this->any())
            ->method('getReportingServiceReportName')
            ->willReturn(ReportName::finance_sales_reconciliation());
        return $mock;
    }
}