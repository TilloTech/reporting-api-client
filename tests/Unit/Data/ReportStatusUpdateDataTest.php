<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use BadMethodCallException;
use Faker\Provider\Uuid;
use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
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
            'user_id' => '234',
            'report_name' => 'finance-sales-reconciliation'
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
        $this->validMessage['id'] = 'not-a-uuid';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (ValidationException $e) {
            $this->assertSame([
                'id' => [
                    'The id must be a valid UUID.'
                ]
            ], $e->validator->errors()->messages());
            return;
        }

        $this->fail('Expected ValidationException but none got');
    }

    /**
     * @test
     */
    public function it_validates_status_is_enum()
    {
        $this->validMessage['status'] = 'foo';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (BadMethodCallException $e) {
            $this->assertStringStartsWith(
                "There's no value foo defined for enum",
                $e->getMessage()
            );
            return;
        }

        $this->fail('Expected BadMethodCallException but none got');
    }

    /**
     * @test
     */
    public function it_validates_job_type_is_enum()
    {
        $this->validMessage['job_type'] = 'bar';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (BadMethodCallException $e) {
            $this->assertStringStartsWith(
                "There's no value bar defined for enum",
                $e->getMessage()
            );
            return;
        }

        $this->fail('Expected BadMethodCallException but none got');
    }

    /**
     * @test
     */
    public function it_validates_job_id_is_filled()
    {
        $this->validMessage['job_id'] = '';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (ValidationException $e) {
            $this->assertSame([
                'job_id' => [
                    'The job id field must have a value.'
                ]
            ], $e->validator->errors()->messages());
            return;
        }

        $this->fail('Expected ValidationException but none got');
    }

    /**
     * @test
     */
    public function it_validates_user_id_is_filled()
    {
        $this->validMessage['user_id'] = '';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (ValidationException $e) {
            $this->assertSame([
                'user_id' => [
                    'The user id field must have a value.'
                ]
            ], $e->validator->errors()->messages());
            return;
        }

        $this->fail('Expected ValidationException but none got');
    }

    /**
     * @test
     */
    public function it_validates_report_name_is_enum()
    {
        $this->validMessage['report_name'] = 'bar';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (BadMethodCallException $e) {
            $this->assertStringStartsWith(
                "There's no value bar defined for enum",
                $e->getMessage()
            );
            return;
        }

        $this->fail('Expected BadMethodCallException but none got');
    }


}