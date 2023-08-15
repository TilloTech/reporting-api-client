<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\OrderDirection;
use Tillo\ReportingApiClient\Tests\Helpers\HasEnumTests;

class OrderDirectionTest extends TestCase
{
    use HasEnumTests;

    static string $enumClass = OrderDirection::class;

    public function enumValueProvider(): array
    {
        return [
            ['ASC'],
            ['DESC'],
        ];
    }
}