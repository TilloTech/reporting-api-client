<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Tillo\ReportingApiClient\Enums\JobType;
use Tillo\ReportingApiClient\Tests\Helpers\HasKebabCaseEnumTests;

class JobTypeTest extends TestCase
{
    use HasKebabCaseEnumTests;

    static string $enumClass = JobType::class;

    public function enumMethodNamesProvider(): array
    {
        return [
            ['ad_hoc'],
            ['scheduled'],
        ];
    }
}