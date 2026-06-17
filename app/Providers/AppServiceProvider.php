<?php

namespace App\Providers;

use App\Services\LeaseService;
use App\Services\PaymentService;
use App\Services\ReportingService;
use App\Services\WorkOrderService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LeaseService::class);
        $this->app->bind(PaymentService::class);
        $this->app->bind(ReportingService::class);
        $this->app->bind(WorkOrderService::class);
    }
}
