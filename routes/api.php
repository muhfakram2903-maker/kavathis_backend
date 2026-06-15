<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Customer Hotel Search (Public)
Route::get('/hotels', [\App\Http\Controllers\Customer\HotelSearchController::class, 'index']);
Route::get('/hotels/{slug}', [\App\Http\Controllers\Customer\HotelSearchController::class, 'show']);

// Payment Webhook (Public, Midtrans will POST here)
Route::post('/payment/webhook', [\App\Http\Controllers\Customer\PaymentController::class, 'webhook']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Customer Routes
    Route::prefix('customer')->group(function () {
        // Profile
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

        // Bookings
        Route::get('/bookings', [\App\Http\Controllers\Customer\BookingController::class, 'index']);
        Route::post('/bookings', [\App\Http\Controllers\Customer\BookingController::class, 'store']);
        Route::get('/bookings/{id}', [\App\Http\Controllers\Customer\BookingController::class, 'show']);
        Route::put('/bookings/{id}/cancel', [\App\Http\Controllers\Customer\BookingController::class, 'cancel']);

        // Payment (Midtrans Snap Token)
        Route::get('/bookings/{id}/payment-token', [\App\Http\Controllers\Customer\PaymentController::class, 'getToken']);
        // Reviews
        Route::post('/reviews', [\App\Http\Controllers\Customer\ReviewController::class, 'store']);
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index']);
        // User Management
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::put('/users/{id}/suspend', [UserController::class, 'suspend']);
        Route::put('/users/{id}/activate', [UserController::class, 'activate']);

        // Hotel Management
        Route::apiResource('hotel-facilities', \App\Http\Controllers\Admin\HotelFacilityController::class)->except(['show']);
        Route::apiResource('hotels', \App\Http\Controllers\Admin\HotelController::class);
        Route::post('hotels/{id}/images', [\App\Http\Controllers\Admin\HotelController::class, 'uploadImage']);

        // Room Management
        Route::apiResource('room-facilities', \App\Http\Controllers\Admin\RoomFacilityController::class)->except(['show']);
        Route::get('hotels/{hotel}/rooms', [\App\Http\Controllers\Admin\RoomController::class, 'index']);
        Route::post('hotels/{hotel}/rooms', [\App\Http\Controllers\Admin\RoomController::class, 'store']);
        Route::get('rooms/{id}', [\App\Http\Controllers\Admin\RoomController::class, 'show']);
        Route::put('rooms/{id}', [\App\Http\Controllers\Admin\RoomController::class, 'update']);
        Route::delete('rooms/{id}', [\App\Http\Controllers\Admin\RoomController::class, 'destroy']);
        Route::post('rooms/{id}/images', [\App\Http\Controllers\Admin\RoomController::class, 'uploadImage']);

        // Reservation Management
        Route::get('bookings', [\App\Http\Controllers\Admin\ReservationController::class, 'index']);
        Route::put('bookings/{id}/accept', [\App\Http\Controllers\Admin\ReservationController::class, 'accept']);
        Route::put('bookings/{id}/reject', [\App\Http\Controllers\Admin\ReservationController::class, 'reject']);
    });

});
