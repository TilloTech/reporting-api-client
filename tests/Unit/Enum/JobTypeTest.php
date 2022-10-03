<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Enum;

use Orchestra\Testbench\TestCase;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tillo\ReportingApiClient\Enums\JobType;

class JobTypeTest extends TestCase
{

    /**
     * @test
     */
    public function it_builds_ad_hoc_from_kebab_case()
    {
        $enum = JobType::fromKebab('ad-hoc');
        EnumAssertions::assertIsEnum($enum);
        EnumAssertions::assertSameEnumLabel($enum, JobType::ad_hoc()->label);
        EnumAssertions::assertSameEnumValue($enum, JobType::ad_hoc()->value);
    }


     /**
      * @test
      * @dataProvider valuesProvider
      */
      public function it_has_expected_values($value)
      {
          EnumAssertions::assertIsEnumValue(JobType::class, $value);
      }

      public function valuesProvider(): array
      {
          return [
              ['ad_hoc'],
              ['scheduled'],
          ];
      }
}