<?php

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Resident;
use App\Models\Unit;
use App\Models\User;
use App\Models\WorkOrder;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo json_encode([
    'database' => DB::connection()->getDatabaseName(),
    'users' => User::count(),
    'properties' => Property::count(),
    'units' => Unit::count(),
    'residents' => Resident::count(),
    'leases' => Lease::count(),
    'work_orders' => WorkOrder::count(),
    'payments' => Payment::count(),
], JSON_PRETTY_PRINT) . PHP_EOL;
