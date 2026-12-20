<?php

use App\Http\Controllers\Admin\AssignController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Redirect root URL based on authentication state
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Role-based Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Account Profile & Security
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Facility Issue Reports (CRUD + ownership enforced in controller)
    Route::resource('reports', ReportController::class);

    // Maintenance Technician Work Order Module
    Route::middleware('role:maintenance,admin')
        ->prefix('maintenance')
        ->name('maintenance.')
        ->group(function () {
            Route::get('/', [MaintenanceController::class, 'index'])->name('index');
            Route::get('/work-orders/{report}', [MaintenanceController::class, 'show'])->name('work-order');
            Route::post('/work-orders/{report}/status', [MaintenanceController::class, 'updateStatus'])->name('update-status');
        });

    // Administrator Management Module
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::post('/reports/{report}/assign', [AssignController::class, 'store'])->name('assign');

            // Buildings CRUD + Soft-Delete Restore
            Route::get('/buildings', [BuildingController::class, 'index'])->name('buildings.index');
            Route::post('/buildings', [BuildingController::class, 'store'])->name('buildings.store');
            Route::put('/buildings/{building}', [BuildingController::class, 'update'])->name('buildings.update');
            Route::delete('/buildings/{building}', [BuildingController::class, 'destroy'])->name('buildings.destroy');
            Route::post('/buildings/{id}/restore', [BuildingController::class, 'restore'])->name('buildings.restore');

            // Categories CRUD + Soft-Delete Restore
            Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
            Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
            Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
            Route::post('/categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');

            // Users & Staff Management
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
            Route::patch('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle');
        });
});
