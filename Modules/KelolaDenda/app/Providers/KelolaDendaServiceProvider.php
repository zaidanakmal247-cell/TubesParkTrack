<?php

namespace Modules\KelolaDenda\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;

class KelolaDendaServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'KelolaDenda';

    protected string $nameLower = 'keloladenda';

    protected array $providers = [
        RouteServiceProvider::class,
    ];
}
