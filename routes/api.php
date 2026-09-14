<?php

use App\Http\Controllers\APi\AuthController;
use App\Http\Controllers\Api\MonumentController;
use App\Http\Controllers\APi\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\EventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MonumentReviewApiController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Forgot Password Routes uthController::class, 'resetPassword']);

// Protected Routes (Butuh Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/user/profile', [ProfileController::class, 'show']);
    Route::put('/user/profile', [ProfileController::class, 'update']);
    Route::post('/user/photo', [ProfileController::class, 'uploadPhoto']);
    
});
Route::prefix('v1')->group(function () {
    // Public Endpointsm
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{id}', [EventController::class, 'show']);
    Route::get('/monuments', [MonumentController::class, 'index']);
    Route::get('/monuments/{id}', [MonumentController::class, 'show']);
    Route::get('/monuments/{monument}/reviews', [MonumentReviewApiController::class, 'index']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/monuments/{id}/feedback', [MonumentController::class, 'storeFeedback']);
        Route::post('/monuments', [MonumentController::class, 'store']);
        Route::post('/events', [EventController::class, 'store']);
        Route::post('/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);

        Route::post('/monuments/{id}', [MonumentController::class, 'update']);
        Route::delete('/monuments/{id}', [MonumentController::class, 'destroy']);
        Route::get('/admin/reviews', [MonumentController::class, 'getAdminDashboardReviews']);
        Route::post('/reviews/{review}/like', [MonumentReviewApiController::class, 'toggleLike']);

    });
});
// code