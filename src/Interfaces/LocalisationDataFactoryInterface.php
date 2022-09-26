<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient\Interfaces;

use Tillo\ReportingApiClient\Data\Formatting\LocalisationData;

interface LocalisationDataFactoryInterface
{
    public function toLocalisationData(): LocalisationData;
}