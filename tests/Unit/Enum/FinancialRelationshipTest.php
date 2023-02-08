<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Tests\Helpers\HasEnumTests;

class FinancialRelationshipTest extends TestCase
{
    use HasEnumTests;

    static string $enumClass = FinancialRelationship::class;

    public function enumValueProvider(): array
    {
        return [
            ['reward-cloud-monies-on-account'],
            ['reward-cloud-credit'],
            ['brand-monies-on-account'],
            ['brand-credit'],
            ['own-terms']
        ];
    }
}