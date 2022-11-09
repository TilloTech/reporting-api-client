<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\DeliveryMethod;
use Tillo\ReportingApiClient\Tests\Helpers\HasEnumTests;

class DeliveryMethodTest extends TestCase
{
    use HasEnumTests;

    static string $enumClass = DeliveryMethod::class;

    public function enumMethodNamesProvider(): array
    {
        return [
            ['code'],
            ['email'],
            ['expiring_url'],
            ['url'],
            ['wrapped']
        ];
    }
}