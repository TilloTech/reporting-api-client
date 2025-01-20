<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data\Requests\Reports\PartnerSalesHistory;

use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;
use Tillo\ReportingApiClient\Tests\Helpers\ReportHelper;
use Tillo\ReportingApiClient\Tests\Helpers\Reports\PartnerSalesHistory\ReportHelper as PartnerReportHelper;

class ReportingJobRequestDataTest extends TestCase
{
    use ConfiguresData;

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
     * @dataProvider partnerSalesHistoryProvider
     */
    public function spoof_job_request_minimal_casts_and_transforms(
        string $userId
    ) {
        // given
        $reportName = $this->dataName();
        $helper = new PartnerReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'partner_id' => "1",
                'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
                'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
                'currency' => "GBP",
                'source_pot_currency' => null,
                'brand' => null,
                'discount_type' => null,
                'financial_relationships' => null,
                'transaction_types' => [
                    'digital_issuance',
                    'cancelled_digital_issuance',
                    'digital_cash_out',
                    'digital_top_up',
                    'physical_activation',
                    'physical_top_up',
                    'cancelled_physical_activation',
                    'cancelled_physical_top_up',
                    'physical_cash_out',
                ],
                'delivery_method' => null,
                'sector' => null,
                'tag' => null
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => $helper->getReportName() === ReportName::partner_sales_history_detail()
                    ? [
                        'has_sector' => true,
                        'has_tags' => true,
                        'has_international_payments' => true
                    ]
                    : null,
            ],
            'requester_id' => $userId
        ];
        $request = $helper->spoofJobRequestMinimal();

        //when
        $actual = $request->toArray();

        // then
        $this->assertEquals($expectedPrimitiveValues, $actual);
    }

    /**
     * @test
     * @dataProvider partnerSalesHistoryProvider
     */
    public function spoof_job_request_maximal_casts_and_transforms(
        string $userId
    ) {
        // given
        $reportName = $this->dataName();
        $helper = new PartnerReportHelper($reportName);
        $expectedPrimitiveValues = [
            'request_id' => $helper->getUuid(),
            'report_name' => $helper->getReportName()->value,
            'file_extension' => 'csv',
            'filters' => [
                'partner_id' => "1",
                'start_datetime' => AbstractReportHelper::fixtureStartDateTime(),
                'end_datetime' => AbstractReportHelper::fixtureEndDateTime(),
                'currency' => "GBP",
                'source_pot_currency' => ['GBP'],
                'brand' => 'brand',
                'discount_type' => 'standard-discount',
                'financial_relationships' => [
                    'reward-cloud-monies-on-account',
                    'reward-cloud-credit'
                ],
                'transaction_types' => [
                    'digital_issuance',
                    'cancelled_digital_issuance',
                    'digital_cash_out',
                    'digital_top_up',
                ],
                'delivery_method' => 'url',
                'sector' => 'sector',
                'tag' => 'tag'
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => $helper->getReportName() === ReportName::partner_sales_history_detail()
                    ? [
                        'has_sector' => true,
                        'has_tags' => true,
                        'has_international_payments' => true,
                    ]
                    : null,
            ],
            'requester_id' => $userId
        ];
        $request = $helper->spoofJobRequestMaximal();

        //when
        $actual = $request->toArray();

        // then
        $this->assertEquals($expectedPrimitiveValues, $actual);
    }

    /**
     *  returns filter owner attribute, requester user id
     */
    public function partnerSalesHistoryProvider(): array
    {
        return [
            ReportName::partner_sales_history_detail()->value => [
                ReportHelper::TEST_DOUBLE_PH_PARTNER_REQUESTER_ID,
            ],
        ];
    }

    /**
     * @test
     */
    public function it_throws_validation_error_when_request_id_is_not_a_uuid()
    {
        // arrange
        $request_id = 'invalid';
        $reportName = ReportName::partner_sales_history_detail();
        $helper = new PartnerReportHelper($reportName->value);

        //act
        try {
            ReportingJobRequestData::validate([
                'report_name' => $reportName,
                'filters' => $helper->spoofJobFiltersMinimal(),
                'formatting' => FormattingData::from([
                    'localisation' => $helper->spoofLocalisation(),
                    'column_flags' => null
                ]),
                'file_extension' => 'csv',
                'request_id' => $request_id,
                'requester_id' => ReportHelper::TEST_DOUBLE_PH_PARTNER_REQUESTER_ID
            ]);
        } catch (ValidationException $e) {
            // assert
            $this->assertSame([
                'The request id field must be a valid UUID.'
            ], $e->validator->errors()->messages()['request_id']);
            return;
        }
    }
}