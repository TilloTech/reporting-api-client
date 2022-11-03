<?php
declare(strict_types=1);

namespace Tillo\ReportingApiClient;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ReportingApiClientServiceProvider extends PackageServiceProvider
{

    public function configurePackage(Package $package): void
    {
        $package
            ->name('reporting-api-client')
            ->hasConfigFile(['reporting-api-client', 'data']);
    }

    public function packageRegistered()
    {
        $this->app->singleton(ReportingApiClient::class, function ($app) {
            return new ReportingApiClient(
                $app['config']['reporting-api-client']['url'],
                (int)$app['config']['reporting-api-client']['timeout'],
                (int)$app['config']['reporting-api-client']['retries']
            );
        });
    }
}