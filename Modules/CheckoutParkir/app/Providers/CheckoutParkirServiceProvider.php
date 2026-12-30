<?php

namespace Modules\CheckoutParkir\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;

class CheckoutParkirServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'CheckoutParkir';

    protected string $nameLower = 'checkoutparkir';

    protected array $providers = [
        RouteServiceProvider::class,
    ];
}
