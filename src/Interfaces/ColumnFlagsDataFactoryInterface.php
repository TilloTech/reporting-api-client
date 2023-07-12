<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Interfaces;

interface ColumnFlagsDataFactoryInterface
{
    public function toColumnFlagsData(): ColumnFlagsDataInterface;
}