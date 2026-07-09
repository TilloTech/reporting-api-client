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
              ['agency-sales-history'],
              ['brand-company-sales-history'],
              ['brand-sales-history'],
              ['cross-month-sales-and-fulfilment'],
              ['finance-in-flight-sales-transactions'],
              ['finance-international-payments-fx-trade'],
              ['finance-international-payments-fx-trade-settlement'],
              ['finance-sales-reconciliation'],
              ['finance-storefront-sales-reconciliation'],
              ['fvc-cos-bill-payable-consolidated'],
              ['fvc-cos-validation'],
              ['intercompany-sales'],
              ['invoice-data-aggregated'],
              ['invoice-validation'],
              ['light-customers'],
              ['light-vendors'],
              ['managed-brand-sales-history-summary'],
              ['optimus-reconciliation'],
              ['partner-sales-history-detail'],
              ['partner-sales-history-summary'],
              ['prepaid-stock'],
              ['sales-summary-by-month-fee-invoicing'],
              ['sales-summary-by-month-for-sales-and-cos'],
              ['self-billing'],
              ['sl-redemption-journal-aggregated'],
              ['unredeemed-secure-links'],
              ['unknown'],
          ];
      }
}