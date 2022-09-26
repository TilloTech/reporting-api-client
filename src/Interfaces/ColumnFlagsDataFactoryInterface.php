<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Interfaces;

use Tillo\ReportingApiClient\Data\Formatting\ColumnFlagsData;

interface ColumnFlagsDataFactoryInterface
{
    public function toColumnFlagsData(): ColumnFlagsData;
}