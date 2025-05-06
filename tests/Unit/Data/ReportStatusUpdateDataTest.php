<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use BadMethodCallException;
use Faker\Provider\Uuid;
use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\MqMessages\ReportStatusUpdateData;
use Tillo\ReportingApiClient\Enums\ReportName;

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
            'report_name' => 'finance-sales-reconciliation',
            'external_job_id' => 'externalJobId1234'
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
                    'The id field must be a valid UUID.'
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
            ReportStatusUpdateData::validateAndCreate($this->validMessage);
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
            ReportStatusUpdateData::validateAndCreate($this->validMessage);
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
    public function it_validates_user_id_is_filled()
    {
        $this->validMessage['user_id'] = '';
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (ValidationException $e) {
            $this->assertSame([
                'user_id' => [
                    'The user id field is required.'
                ]
            ], $e->validator->errors()->messages());
            return;
        }

        $this->fail('Expected ValidationException but none got');
    }

    /**
     * @test
     */
    public function it_validates_external_id_can_be_missing()
    {
        unset($this->validMessage['external_id']);
        $data = ReportStatusUpdateData::validate($this->validMessage);
        $this->assertArrayNotHasKey('external_id', $data);
    }

     /**
     * @test
     */
    public function it_validates_external_job_id_can_be_missing()
    {
        unset($this->validMessage['external_job_id']);
        $data = ReportStatusUpdateData::validate($this->validMessage);

        $this->assertArrayNotHasKey('external_job_id', $data);
    }

    /**
     * @test
     */
    public function it_validates_external_job_id_can_be_empty()
    {
        $this->validMessage['external_job_id'] = '';
        $data = ReportStatusUpdateData::validate($this->validMessage);

        $this->assertEmpty($data['external_job_id']);
    }

    /**
     * @test
     */
    public function it_validates_job_id_must_be_a_string()
    {
        $this->validMessage['job_id'] = 123;
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (ValidationException $e) {
            $this->assertSame([
                'job_id' => [
                    'The job id field must be a string.'
                ]
            ], $e->validator->errors()->messages());
            return;
        }

        $this->fail('Expected ValidationException but none got');
    }

    /**
     * @test
     */
    public function it_validates_external_job_id_must_be_a_string()
    {
         $this->validMessage['external_job_id'] = 123;
        try {
            ReportStatusUpdateData::validate($this->validMessage);
        } catch (ValidationException $e) {
            $this->assertSame([
                'external_job_id' => [
                    'The external job id field must be a string.'
                ]
            ], $e->validator->errors()->messages());
            return;
        }

        $this->fail('Expected ValidationException but none got');
    }

    /**
     * @test
     */
    public function it_transforms_unexpected_report_name_to_unknown()
    {
        $this->validMessage['report_name'] = 'bar';
        $reportStatusUpdateData = ReportStatusUpdateData::validateAndCreate($this->validMessage);


        $this->assertSame($reportStatusUpdateData->report_name, ReportName::unknown());
    }
}
