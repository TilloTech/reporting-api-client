<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

trait ProvidesRequestHelpers
{
    public function requestHelperProvider(): array
    {
        return [
            [FinanceSalesReconciliationHelper::class]
        ];
    }
}