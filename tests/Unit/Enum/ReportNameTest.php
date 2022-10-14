<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tillo\ReportingApiClient\Enums\ReportName;

class ReportNameTest extends TestCase
{

     /**
      * @test
      * @dataProvider valuesProvider
      */
      public function it_has_expected_values($value)
      {
          EnumAssertions::assertIsEnumValue(ReportName::class, $value);
      }

      public function valuesProvider(): array
      {
          return [
              ['finance_sales_reconciliation'],
              ['partner_sales_history_detail'],
              ['partner_sales_history_summary'],
              ['agency_sales_history'],
              ['brand_company_sales_history'],
              ['brand_sales_history'],
              ['brand_transfer_history'],
          ];
      }
}