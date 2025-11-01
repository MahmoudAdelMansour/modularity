<?php

namespace Modules\Shipment\Providers;

use Illuminate\Support\ServiceProvider;

class ShipmentServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadmigrationsFrom(__DIR__.'/../database/migrations');
    }

}
