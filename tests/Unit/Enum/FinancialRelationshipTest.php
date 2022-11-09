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

    public function enumMethodNamesProvider(): array
    {
        return [
            ['reward_cloud_monies_on_account'],
            ['reward_cloud_credit'],
            ['brand_monies_on_account'],
            ['brand_credit'],
            ['own_terms']
        ];
    }
}