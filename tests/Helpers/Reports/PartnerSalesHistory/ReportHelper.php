<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Tests\Helpers\Reports\PartnerSalesHistory;

use Exception;
use Tillo\ReportingApiClient\Data\Formatting\FormattingData;
use Tillo\ReportingApiClient\Data\Requests\ReportingJobRequestData;
use Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory\ColumnFlagsData;
use Tillo\ReportingApiClient\Enums\DeliveryMethod;
use Tillo\ReportingApiClient\Enums\DiscountType;
use Tillo\ReportingApiClient\Enums\FinancialRelationship;
use Tillo\ReportingApiClient\Enums\OrderDirection;
use Tillo\ReportingApiClient\Enums\ReportName;
use Tillo\ReportingApiClient\Enums\TransactionType;
use Tillo\ReportingApiClient\Interfaces\ColumnFlagsDataInterface;
use Tillo\ReportingApiClient\Interfaces\FilterDataInterface;
use Tillo\ReportingApiClient\Data\Requests\Reports\PartnerSalesHistory\FilterData;
use Tillo\ReportingApiClient\Tests\Helpers\AbstractReportHelper;

class ReportHelper extends AbstractReportHelper
{
    public function spoofJobRequestMinimal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofJobFiltersMinimal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->spoofLocalisation(),
                'column_flags' => $this->reportName === ReportName::partner_sales_history_detail()
                    ? $this->spoofColumnFlags()
                    : null
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => self::TEST_DOUBLE_PH_PARTNER_REQUESTER_ID
        ]);
    }

    public function spoofJobRequestMaximal(): ReportingJobRequestData
    {
        return ReportingJobRequestData::from([
            'report_name' => $this->reportName,
            'filters' => $this->spoofJobFiltersMaximal(),
            'formatting' => FormattingData::from([
                'localisation' => $this->spoofLocalisation(),
                'column_flags' => $this->reportName === ReportName::partner_sales_history_detail()
                        ? $this->spoofColumnFlags()
                        : null
            ]),
            'file_extension' => 'csv',
            'request_id' => $this->uuid,
            'requester_id' => self::TEST_DOUBLE_PH_PARTNER_REQUESTER_ID
        ]);
    }

    public function spoofJobFiltersMinimal(
        ?string $startDateTime = null,
        ?string $endDateTime = null
    ): FilterDataInterface {
        $class = match ($this->reportName->value) {
            ReportName::partner_sales_history_detail()->value => FilterData::class,
            ReportName::partner_sales_history_summary()->value => FilterData::class,
            default => throw new Exception("Unexpected match value: {$this->reportName->value}"),
        };

        // null/All has to exclude internal transaction types
        $allDigital = [
            TransactionType::digital_issuance(),
            TransactionType::cancelled_digital_issuance(),
            TransactionType::digital_cash_out(),
            TransactionType::digital_top_up(),
        ];
        $allPhysical = [
            TransactionType::physical_activation(),
            TransactionType::physical_top_up(),
            TransactionType::cancelled_physical_activation(),
            TransactionType::cancelled_physical_top_up(),
            TransactionType::physical_cash_out(),
        ];
        $onlyExternalTransactionTypes = [
            'transaction_types' => array_merge($allDigital, $allPhysical)
        ];

        /** @noinspection PhpUndefinedMethodInspection */
        return $class::from(array_merge(
            $this->spoofRequiredProperties(),
            $this->spoofDateTimeRangeProperties(),
            $onlyExternalTransactionTypes
        ));
    }

    public function spoofJobFiltersMaximal(): FilterDataInterface
    {
        $minimal = $this->spoofJobFiltersMinimal()->toArray();
        $maximal = array_merge($minimal, $this->spoofOptionalProperties());

        /** @noinspection PhpUndefinedMethodInspection */
        return FilterData::from($maximal);
    }

    protected function spoofRequiredProperties(): array
    {
        return [
            'partner_id' => 1,
            'currency' => 'GBP',
        ];
    }

    protected function spoofOptionalProperties(): array
    {
        return [
            'source_pot_currency' => ['GBP'],
            'brand' => 'brand',
            'discount_type' => DiscountType::standard_discount(),
            'financial_relationships' => [
                FinancialRelationship::reward_cloud_monies_on_account(),
                FinancialRelationship::reward_cloud_credit()
            ],
            'transaction_types' => [
                TransactionType::digital_issuance(),
                TransactionType::cancelled_digital_issuance(),
                TransactionType::digital_cash_out(),
                TransactionType::digital_top_up(),
            ],
            'delivery_method' => DeliveryMethod::url(),
            'sector' => 'sector',
            'tag' => 'tag',
            'order_by' => 'created_at',
            'order_direction' => OrderDirection::DESC()
        ];
    }

    public function spoofColumnFlags(bool $enabled = true): ColumnFlagsDataInterface
    {
        return ColumnFlagsData::from([
            'has_sector' => $enabled,
            'has_tags' => $enabled,
            'has_international_payments' => $enabled,
        ]);
    }
}