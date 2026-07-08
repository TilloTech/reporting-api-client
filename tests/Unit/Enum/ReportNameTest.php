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
              ['finance-in-flight-sales-transactions'],
              ['agency-sales-history'],
              ['brand-company-sales-history'],
              ['brand-sales-history'],
              ['partner-sales-history-detail'],
              ['partner-sales-history-summary'],
              ['cross-month-sales-and-fulfilment'],
              ['sales-summary-by-month-for-sales-and-cos'],
              ['sales-summary-by-month-fee-invoicing'],
              ['finance-international-payments-fx-trade'],
              ['finance-international-payments-fx-trade-settlement'],
              ['finance-storefront-sales-reconciliation'],
              ['unredeemed-secure-links'],
              ['intercompany-sales'],
              ['self-billing'],
              ['managed-brand-sales-history-summary'],
              ['invoice-data-aggregated'],
              ['invoice-validation'],
              ['optimus-reconciliation'],
              ['light-customers'],
              ['light-vendors'],
              ['fvc-cos-bill-payable-consolidated'],
              ['fvc-cos-validation'],
              ['sl-redemption-journal-aggregated'],
              ['prepaid-stock'],
              ['unknown'],
          ];
      }
}