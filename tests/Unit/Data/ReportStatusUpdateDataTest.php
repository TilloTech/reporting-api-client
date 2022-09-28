<?php
declare(strict_types=1);


namespace Tests\Unit\Data;

use Faker\Provider\Uuid;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\MqMessages\ReportStatusUpdateData;

class ReportStatusUpdateDataTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    /**
     * @test
     */
     public function it_builds_from_completed_adhoc_message()
     {
         $this->expectNotToPerformAssertions();
         ReportStatusUpdateData::from([
            'id' => Uuid::uuid(),
            'status' => 'completed',
            'job_type' => 'adhoc',
            'job_id' => Uuid::uuid(),
            'user_id' => Uuid::uuid()
         ]);
     }
}