<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', function () {
    if (auth::check()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminController::class, 'login'])
            ->name('login');

        Route::post('/login', [AdminController::class, 'authenticate'])
            ->name('authenticate');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/monuments', [AdminController::class, 'monuments'])
            ->name('monuments.index');
        Route::post('/monuments', [AdminController::class, 'storeMonument'])
            ->name('monuments.store');
        Route::get('/monuments/{monument}/edit', [AdminController::class, 'editMonument'])
            ->name('monuments.edit');
        Route::put('/monuments/{monument}', [AdminController::class, 'updateMonument'])
            ->name('monuments.update');
        Route::delete('/monuments/{monument}', [AdminController::class, 'destroyMonument'])
            ->name('monuments.destroy');

        Route::get('/events', [AdminController::class, 'events'])
            ->name('events.index');
        Route::post('/events', [AdminController::class, 'storeEvent'])
            ->name('events.store');
        Route::get('/events/{event}/edit', [AdminController::class, 'editEvent'])
            ->name('events.edit');
        Route::put('/events/{event}', [AdminController::class, 'updateEvent'])
            ->name('events.update');
        Route::delete('/events/{event}', [AdminController::class, 'destroyEvent'])
            ->name('events.destroy');

        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('logout');
        Route::get('/reviews', [AdminController::class, 'getAdminDashboardReviews'])
            ->name('reviews.index');
        Route::patch('/reviews/{review}/action-status', [AdminController::class, 'updateActionStatus'])
            ->name('reviews.updateStatus');
    });
});
