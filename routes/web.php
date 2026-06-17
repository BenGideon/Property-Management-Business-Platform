<?php

use App\Http\Controllers\Web\BuildingController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LeaseController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\Web\Portal\ResidentPortalController;
use App\Http\Controllers\Web\PropertyController;
use App\Http\Controllers\Web\ResidentController;
use App\Http\Controllers\Web\UnitController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\VendorController;
use App\Http\Controllers\Web\WorkOrderCommentController;
use App\Http\Controllers\Web\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'marketing.home')->name('home');
Route::view('/about', 'marketing.about')->name('about');
Route::view('/contact', 'marketing.contact')->name('contact');

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:super-admin|property-manager|staff|maintenance-technician')->group(function (): void {
        Route::resource('properties', PropertyController::class);
        Route::resource('buildings', BuildingController::class);
        Route::resource('units', UnitController::class);
        Route::resource('residents', ResidentController::class);
        Route::resource('leases', LeaseController::class)->except(['edit', 'update']);
        Route::post('/leases/{lease}/terminate', [LeaseController::class, 'terminate'])->name('leases.terminate');
        Route::resource('vendors', VendorController::class);
        Route::get('/work-orders/board', [WorkOrderController::class, 'board'])->name('work-orders.board');
        Route::resource('work-orders', WorkOrderController::class);
        Route::post('/work-orders/{workOrder}/comments', WorkOrderCommentController::class)->name('work-orders.comments.store');
        Route::resource('payments', PaymentController::class)->except(['edit', 'update']);
    });

    Route::middleware('role:super-admin|property-manager')->resource('users', UserController::class)->except(['show', 'edit', 'update', 'destroy']);

    Route::prefix('portal')->name('portal.')->middleware('role:resident')->group(function (): void {
        Route::get('/', [ResidentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/lease', [ResidentPortalController::class, 'lease'])->name('lease');
        Route::get('/payments', [ResidentPortalController::class, 'payments'])->name('payments');
        Route::get('/service-requests', [ResidentPortalController::class, 'serviceRequests'])->name('service-requests.index');
        Route::post('/service-requests', [ResidentPortalController::class, 'storeServiceRequest'])->name('service-requests.store');
    });
});

require __DIR__.'/auth.php';
