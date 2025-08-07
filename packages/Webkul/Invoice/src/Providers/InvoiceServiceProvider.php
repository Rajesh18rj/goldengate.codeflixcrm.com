<?php

namespace Webkul\Invoice\Providers;

use Illuminate\Support\ServiceProvider;
use Webkul\Invoice\Contracts\Invoice;
use Webkul\Invoice\Models\Invoice as InvoiceModel;

class InvoiceServiceProvider extends ServiceProvider
{
public function register()
{
    $this->app->bind(
        \Webkul\Invoice\Contracts\InvoiceItem::class,
        \Webkul\Invoice\Models\InvoiceItem::class
    );
    
    // Add these if not already present
    $this->app->bind(
        \Webkul\Invoice\Contracts\Invoice::class,
        \Webkul\Invoice\Models\Invoice::class
    );
    
    $this->app->singleton(InvoiceRepository::class);
    $this->app->singleton(InvoiceItemRepository::class);
}
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}