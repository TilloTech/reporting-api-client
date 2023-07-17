<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;

use DateTimeInterface;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Foundation\Application;
use Spatie\Enum\Enum;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Transformers\ArrayableTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\LaravelData\Transformers\EnumTransformer;

trait ConfiguresData
{
    /**
     * Packages bootstrap differently, so this method adds necessary config data to allow testing of the package
     * @param Application $app
     */
    protected function configureData(Application $app): void
    {
        $app->config->set("data.date_format", 'Y-m-d H:i:s');
        $enumClass = Enum::class;
        $app->config->set("data.casts.$enumClass", EnumCast::class);
        $app->config->set("data.transformers.$enumClass", EnumTransformer::class);

        $dateTimeClass = DateTimeInterface::class;
        $app->config->set("data.casts.$dateTimeClass", DateTimeInterfaceCast::class);
        $app->config->set("data.transformers.$dateTimeClass", DateTimeInterfaceTransformer::class);

        $arrayableClass = Arrayable::class;
        $app->config->set("data.transformers.$arrayableClass", ArrayableTransformer::class);
    }
}