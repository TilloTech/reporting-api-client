<?php /** @noinspection PhpUnhandledExceptionInspection */
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Tests\Helpers\HasEnumTests;

class TransactionTypeTest extends TestCase
{
    use HasEnumTests;

    static string $enumClass = TransactionType::class;

    public function enumValueProvider(): array
    {
        return [
            ['cancelled_digital_issuance'],
            ['cancelled_physical_activation'],
            ['cancelled_physical_top_up'],
            ['physical_activation'],
            ['physical_top_up'],
            ['balance_check'],
            ['digital_cash_out'],
            ['physical_cash_out'],
            ['link_balance_reduction'],
            ['link_balance_credit'],
            ['partner_breakage_allocation'],
            ['tillo_breakage_allocation'],
            ['digital_top_up'],
            ['partner_breakage_reversal'],
            ['tillo_breakage_reversal'],
        ];
    }

}