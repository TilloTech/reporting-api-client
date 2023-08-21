<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\DiscountType;
use Tillo\ReportingApiClient\Tests\Helpers\HasEnumTests;

class DiscountTypeTest extends TestCase
{
    use HasEnumTests;

    static string $enumClass = DiscountType::class;

    public function enumValueProvider(): array
    {
        return [
            ['standard-discount'],
            ['promotional-discount'],
        ];
    }
}