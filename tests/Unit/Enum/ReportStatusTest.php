<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tillo\ReportingApiClient\Enums\ReportStatus;

class ReportStatusTest extends TestCase
{

     /**
      * @test
      * @dataProvider valuesProvider
      */
      public function it_has_expected_values($value)
      {
          EnumAssertions::assertIsEnumValue(ReportStatus::class, $value);
      }

      public function valuesProvider(): array
      {
          return [
              ['received'],
              ['queued'],
              ['processing'],
              ['exporting'],
              ['uploading'],
              ['completed'],
              ['failed'],
          ];
      }
}