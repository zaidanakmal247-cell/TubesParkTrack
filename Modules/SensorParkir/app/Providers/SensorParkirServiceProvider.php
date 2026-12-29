<?php

namespace Modules\SensorParkir\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;

class SensorParkirServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'SensorParkir';

    protected string $nameLower = 'sensorparkir';

    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];
}
