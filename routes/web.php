<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\NasController;
use App\Http\Controllers\IpPoolController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/api/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // Subscribers Management
    Route::resource('subscribers', SubscriberController::class);
    Route::post('subscribers/{subscriber}/activate', [SubscriberController::class, 'activate'])->name('subscribers.activate');
    Route::post('subscribers/{subscriber}/suspend', [SubscriberController::class, 'suspend'])->name('subscribers.suspend');
    Route::post('subscribers/{subscriber}/renew', [SubscriberController::class, 'renew'])->name('subscribers.renew');
    Route::post('subscribers/{subscriber}/disconnect', [SubscriberController::class, 'disconnect'])->name('subscribers.disconnect');

    // Packages Management
    Route::resource('packages', PackageController::class);

    // NAS Management
    Route::resource('nas', NasController::class);
    Route::post('nas/{nas}/test', [NasController::class, 'test'])->name('nas.test');

    // IP Pools Management
    Route::resource('ip-pools', IpPoolController::class);
    Route::post('ip-pools/bulk-create', [IpPoolController::class, 'bulkCreate'])->name('ip-pools.bulk-create');
    Route::post('ip-pools/{ipPool}/release', [IpPoolController::class, 'release'])->name('ip-pools.release');
    Route::delete('ip-pools/bulk-destroy', [IpPoolController::class, 'bulkDestroy'])->name('ip-pools.bulk-destroy');

    // System Management
    Route::prefix('system')->name('system.')->group(function () {
        Route::get('services', [SystemController::class, 'services'])->name('services');
        Route::post('services/restart', [SystemController::class, 'restartService'])->name('services.restart');
        Route::get('change-ip', [SystemController::class, 'showChangeIp'])->name('change-ip');
        Route::post('change-ip', [SystemController::class, 'changeIp'])->name('change-ip.update');
        Route::get('database-stats', [SystemController::class, 'databaseStats'])->name('database-stats');
        Route::post('clear-cache', [SystemController::class, 'clearCache'])->name('clear-cache');
    });

    // User Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [AuthController::class, 'profile'])->name('show');
        Route::put('/', [AuthController::class, 'updateProfile'])->name('update');
        Route::put('/password', [AuthController::class, 'updatePassword'])->name('password');
    });
});

// Redirect root to dashboard or login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});
