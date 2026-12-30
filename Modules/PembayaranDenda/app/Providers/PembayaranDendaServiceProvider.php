<?php

namespace Modules\PembayaranDenda\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;

class PembayaranDendaServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'PembayaranDenda';

    protected string $nameLower = 'pembayarandenda';

    protected array $providers = [
        RouteServiceProvider::class,
    ];
}
