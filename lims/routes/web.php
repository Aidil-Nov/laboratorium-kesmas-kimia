<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SampleCategoryController;

// ============================================================================
// PUBLIC ROUTES (No authentication required)
// ============================================================================

Route::get('/', function () {
    return view('dashboard');
});

// ============================================================================
// AUTHENTICATION ROUTES
// ============================================================================

// Guest-only routes (redirect if already authenticated)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    Route::get('/register', [AuthenticatedSessionController::class, 'createRegister'])
        ->name('register');

    Route::post('/register', [AuthenticatedSessionController::class, 'storeRegister'])
        ->name('register.store');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // ========================================================================
    // DASHBOARD (Role-aware)
    // ========================================================================
    Route::get('/dashboard', function () {
        $roleSlug = optional(auth()->user()->role)->slug;
        return view('dashboard', compact('roleSlug'));
    })->name('dashboard');

    // ========================================================================
    // FPPS REGISTRATION & SAMPLE MANAGEMENT (FR-04)
    // ========================================================================
    Route::middleware('role:admin_sistem')->group(function () {
        // Test Requests (FPPS Registration)
        Route::get('/test-requests/create', [App\Http\Controllers\TestRequestController::class, 'create'])
            ->name('test-requests.create');
        Route::post('/test-requests', [App\Http\Controllers\TestRequestController::class, 'store'])
            ->name('test-requests.store');
        Route::get('/test-requests/{testRequest}', [App\Http\Controllers\TestRequestController::class, 'show'])
            ->name('test-requests.show');

        // Sampling Schedules
        Route::middleware('role:admin_sistem')->group(function () {
            Route::get('/test-requests/{testRequest}/sampling-schedules/create',
                [App\Http\Controllers\TestRequestController::class, 'samplingScheduleCreate'])
                ->name('sampling-schedules.create');
            Route::post('/test-requests/{testRequest}/sampling-schedules',
                [App\Http\Controllers\TestRequestController::class, 'samplingScheduleStore'])
                ->name('sampling-schedules.store');
        });

        // Verification Workflow (FR-05/FR-06)
        Route::middleware('role:penyelia')->group(function () {
            Route::post('/verification-log', [App\Http\Controllers\VerificationLogController::class, 'store'])
                ->name('verification-log.store');
        });

        Route::middleware('role:manajer_teknis')->group(function () {
            Route::post('/verification-log', [App\Http\Controllers\VerificationLogController::class, 'store'])
                ->name('verification-log.store');
        });

        Route::middleware('role:kasi_kesmas')->group(function () {
            Route::post('/verification-log', [App\Http\Controllers\VerificationLogController::class, 'store'])
                ->name('verification-log.store');
        });

        // ========================================================================
        // MASTER DATA (Admin Sistem only)
        // ========================================================================
        Route::resource('roles', RoleController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);

        // ========================================================================
        // MASTER DATA (Admin Sistem only)
        // ========================================================================
        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::resource('sample-categories', SampleCategoryController::class)->except(['show']);
        Route::resource('parameters', ParameterController::class)->except(['show']);
        // TODO: Route::resource('sample-category-parameters', SampleCategoryParameterController::class)->except(['show']);
    });
});

