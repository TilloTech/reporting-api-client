<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests;

use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Requests\ListRequestedReportsRequestData;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ReportHelper;

class ListRequestedReportsRequestDataTest extends TestCase
{
    use ConfiguresData;
    use WithFaker;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $this->configureData($app);
    }

    /**
     * @test
     */
    public function it_throws_validation_error_when_request_id_is_not_a_uuid()
    {
        // arrange
        $request_id = 'invalid';

        //act
        try {
            ListRequestedReportsRequestData::validate([
                'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
                'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
                'request_id' => $request_id,
                'requester_id' => ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
            ]);
        } catch (ValidationException $e) {
            // assert
            $this->assertSame([
                'The request id field must be a valid UUID.'
            ], $e->validator->errors()->messages()['request_id']);
            return;
        }
    }

    /**
     * @test
     */
    public function it_throws_validation_error_on_invalid_sort_order()
    {
        // arrange
        $order_by = 'invalid';

        // assert
        $this->expectException(ValidationException::class);

        //act
        ListRequestedReportsRequestData::validate([
            'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
            'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
            'request_id' => $this->faker->uuid(),
            'requester_id' => ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
            'order_by' => $order_by,
            'pagination_index' => 1,
        ]);
    }

    /**
     * @test
     * @dataProvider provideOrderBy
     */
    public function it_validates_sort_order(string $order_by)
    {
        // arrange / act
         ListRequestedReportsRequestData::validate([
             'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
             'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
             'request_id' => $this->faker()->uuid(),
             'requester_id' => ReportHelper::TEST_DOUBLE_BH_BRAND_REQUESTER_ID,
             'order_by' => $order_by,
             'pagination_index' => 1,
        ]);

        // assert
        $this->addToAssertionCount(1);
    }

    public function provideOrderBy(): array
    {
        return [
            ['created_at|ASC'],
            ['created_at|DESC']
        ];
    }
}