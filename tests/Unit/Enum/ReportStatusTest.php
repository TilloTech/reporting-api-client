<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\ReportStatus;
use Tillo\ReportingApiClient\Tests\Helpers\HasEnumTests;

class ReportStatusTest extends TestCase
{
    use HasEnumTests;

    static string $enumClass = ReportStatus::class;

    public function enumValueProvider(): array
    {
        return [
            ['received'],
            ['queueing'],
            ['processing'],
            ['exporting'],
            ['uploading'],
            ['completed'],
            ['failed'],
            ['cancelled'],
        ];
    }
}