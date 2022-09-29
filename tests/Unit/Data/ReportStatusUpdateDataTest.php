<?php
declare(strict_types=1);


namespace Tests\Unit\Data;

use Faker\Provider\Uuid;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Throwable;
use Tillo\ReportingApiClient\Data\MqMessages\ReportStatusUpdateData;

class ReportStatusUpdateDataTest extends TestCase
{
    /*
     * RFC Report status updates via pub/sub
     * defines valid message structure
     */
    protected array $validMessage;

    public function setUp(): void
    {
        parent::setUp();
        $this->validMessage = [
            'id' => Uuid::uuid(),
            'status' => 'completed',
            'job_type' => 'ad-hoc',
            'job_id' => '123',
            'user_id' => '234'
        ];
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    /**
     * @test
     */
    public function it_builds_from_valid_message()
    {
        $this->expectNotToPerformAssertions();
        // all keys are required fields
        ReportStatusUpdateData::from($this->validMessage);
    }

    /**
     * @test
     */
    public function it_validates_id_is_uuid()
    {
        $this->expectNotToPerformAssertions();
        $this->validMessage['id'] = 'not-a-uuid';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
            $this->fail();
        } catch (Throwable $e) {
        }
    }

    /**
     * @test
     */
    public function it_validates_status_is_enum()
    {
        $this->expectNotToPerformAssertions();
        $this->validMessage['status'] = 'foo';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
            $this->fail();
        } catch (Throwable $e) {
        }
    }

    /**
     * @test
     */
    public function it_validates_job_type_is_enum()
    {
        $this->expectNotToPerformAssertions();
        $this->validMessage['job_type'] = 'foo';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
            $this->fail();
        } catch (Throwable $e) {
        }
    }

    /**
     * @test
     */
    public function it_validates_job_id_is_filled()
    {
        $this->expectNotToPerformAssertions();
        $this->validMessage['job_id'] = '';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
            $this->fail();
        } catch (Throwable $e) {
        }
    }

    /**
     * @test
     */
    public function it_validates_user_id_is_filled()
    {
        $this->expectNotToPerformAssertions();
        $this->validMessage['user_id'] = '';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
            $this->fail();
        } catch (Throwable $e) {
        }
    }
}