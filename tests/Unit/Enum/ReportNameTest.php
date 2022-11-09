<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\HasKebabCaseEnumTests;

class ReportNameTest extends TestCase
{
    use HasKebabCaseEnumTests;

    static string $enumClass = ReportName::class;

    public function enumMethodNamesProvider(): array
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