<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Unit\Data;

use Illuminate\Contracts\Support\Arrayable;
use Orchestra\Testbench\TestCase;
use Spatie\Enum\Enum;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\LaravelData\Transformers\ArrayableTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\LaravelData\Transformers\EnumTransformer;
use Tillo\ReportingApiClient\Tests\Helpers\FinanceSalesReconciliationHelper;
use Tillo\ReportingApiClient\Tests\Helpers\ProvidesRequestHelpers;
use Tillo\ReportingApiClient\Tests\Helpers\ReportingJobHelper;

class ReportingJobRequestDataTest extends TestCase
{
    use ProvidesRequestHelpers;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app)
    {
        $enumClass = Enum::class;
        $app->config->set("data.transformers.$enumClass", EnumTransformer::class);
        $dateTimeClass = DateTimeInterface::class;
        $app->config->set("data.transformers.$dateTimeClass", DateTimeInterfaceTransformer::class);
        $arrayableClass = Arrayable::class;
        $app->config->set("data.transformers.$arrayableClass", ArrayableTransformer::class);
    }


    /**
     * @test
     */
    public function finance_sales_reconciliation_request_minimal_transforms_to_primitive_values()
    {
        // given
        $helper = new FinanceSalesReconciliationHelper();
        $day = ReportingJobHelper::REPRESENTATIVE_DAY;
        $expectedPrimitiveValues = [
            'report_request_id' => $helper->uuid,
            'report_name' => $helper->reportName->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => "$day 00:00:00",
                'end_datetime' => "$day 23:59:59",
                'agency' => null,
                'brand' => null,
                'brand_company' => null,
                'currency' => null,
                'maximum_face_value' => null,
                'minimum_face_value' => null,
                'partner' => null,
                'processor' => null,
                'financial_relationships' => null,
                'search_field' => null,
                'status' => null,
                'transaction_types' => null
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => [
                    'has_commercial_role' => false,
                    'has_sectors' => false,
                    'has_tags' => false
                ],
            ],
            'requester_id' => '1'
        ];
        $request = $helper->spoofRequestMinimal();

        //when
        $actual = $request->toArray();

        // then
        $this->assertEquals($expectedPrimitiveValues, $actual);
    }

    /**
     * @test
     */
    public function finance_sales_reconciliation_request_maximal_transforms_to_primitive_values()
    {
        // given
        $helper = new FinanceSalesReconciliationHelper();
        $day = ReportingJobHelper::REPRESENTATIVE_DAY;
        $expectedPrimitiveValues = [
            'report_request_id' => $helper->uuid,
            'report_name' => $helper->reportName->value,
            'file_extension' => 'csv',
            'filters' => [
                'start_datetime' => "$day 00:00:00",
                'end_datetime' => "$day 23:59:59",
                'agency' => 'agency',
                'brand' => 'brand',
                'brand_company' => 'brand_company',
                'currency' => 'GBP',
                'maximum_face_value' => 10.0,
                'minimum_face_value' => 1.0,
                'partner' => 'partner',
                'processor' => 'processor',
                'financial_relationships' => [
                    'reward_cloud_monies_on_account',
                    'reward_cloud_credit'
                ],
                'search_field' => 'search_field',
                'status' => 'success',
                'transaction_types' => [
                    'digital_issuance',
                    'cancelled_digital_issuance',
                    'digital_cash_out'
                ]
            ],
            'formatting' => [
                'localisation' => [
                    'timezone' => 'Europe/London',
                    'date_format' => 'Y/m/d',
                    'number_format' => ',.'
                ],
                'column_flags' => [
                    'has_commercial_role' => true,
                    'has_sectors' => true,
                    'has_tags' => true
                ],
            ],
            'requester_id' => '1'
        ];
        $request = $helper->spoofRequestMaximal();

        //when
        $actual = $request->toArray();

        // then
        $this->assertEquals($expectedPrimitiveValues, $actual);
    }

}