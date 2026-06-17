<?php

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\ResidentController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Api\WorkOrderCommentController;
use App\Http\Controllers\Api\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function (): void {
    Route::apiResource('properties', PropertyController::class);
    Route::apiResource('units', UnitController::class);
    Route::apiResource('residents', ResidentController::class);
    Route::get('/residents/{resident}/payments', [ResidentController::class, 'payments']);
    Route::apiResource('work-orders', WorkOrderController::class);
    Route::patch('/work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus']);
    Route::post('/work-orders/{workOrder}/comments', WorkOrderCommentController::class);
    Route::apiResource('payments', PaymentController::class)->except(['update']);
    Route::get('/dashboard/finance', [DashboardController::class, 'finance']);
    Route::get('/dashboard/occupancy', [DashboardController::class, 'occupancy']);
});
