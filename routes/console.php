<?php

use App\Services\LeaseService;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Schedule;

Schedule::call(fn () => app(PaymentService::class)->markOverdue())->daily();
Schedule::call(fn () => app(LeaseService::class)->expireAll())->daily();
