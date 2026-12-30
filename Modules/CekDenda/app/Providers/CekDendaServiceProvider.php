<?php

namespace Modules\CekDenda\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;

class CekDendaServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'CekDenda';

    protected string $nameLower = 'cekdenda';

    protected array $providers = [
        RouteServiceProvider::class,
    ];
}
