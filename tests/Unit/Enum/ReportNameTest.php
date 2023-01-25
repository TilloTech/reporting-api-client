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

    public function enumValueProvider(): array
      {
          return [
              ['finance-sales-reconciliation'],
              ['partner-sales-history-detail'],
              ['partner-sales-history-summary'],
              ['agency-sales-history'],
              ['brand-company-sales-history'],
              ['brand-sales-history'],
              ['brand-transfer-history'],
              ['finance-in-flight-sales-transactions'],
          ];
      }
}