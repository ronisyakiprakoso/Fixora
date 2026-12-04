<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware('role:employee')->group(function () {
        Route::get('maintenance-requests/create', [MaintenanceRequestController::class, 'create'])
            ->name('maintenance-requests.create');
        Route::post('maintenance-requests', [MaintenanceRequestController::class, 'store'])
            ->name('maintenance-requests.store');
    });
    Route::resource('maintenance-requests', MaintenanceRequestController::class)
        ->except(['create', 'store']);
    Route::resource('work-orders', WorkOrderController::class)
        ->middleware('role:admin,facility-manager,technician');

    Route::middleware('role:admin')->group(function () {
        Route::get('/user-roles', [UserRoleController::class, 'index'])->name('user-roles.index');
        Route::post('/user-roles', [UserRoleController::class, 'store'])->name('user-roles.store');
        Route::put('/user-roles/{user}/role', [UserRoleController::class, 'update'])->name('user-roles.update');
    });

    Route::middleware('role:admin,facility-manager')->group(function () {
        Route::resource('buildings', BuildingController::class);
        Route::resource('locations', LocationController::class);
        Route::resource('assets', AssetController::class);
        Route::resource('technicians', TechnicianController::class);
        Route::resource('spare-parts', SparePartController::class);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
