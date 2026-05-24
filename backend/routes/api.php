<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\VenueController;
use App\Http\Controllers\Api\TicketCategoryController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ContactMessageController;

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\EventImageController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/artists', [ArtistController::class, 'index']);
Route::get('/venues', [VenueController::class, 'index']);

Route::post('/contact-messages', [ContactMessageController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/my-reservations', [ReservationController::class, 'myReservations']);
    Route::apiResource('reservations', ReservationController::class)->only(['store', 'show']);

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::apiResource('users', UserController::class);
        Route::apiResource('events', EventController::class);
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('artists', ArtistController::class);
        Route::apiResource('venues', VenueController::class);
        Route::apiResource('ticket-categories', TicketCategoryController::class);
        Route::apiResource('reservations', ReservationController::class)->only(['index', 'update', 'destroy']);
        Route::apiResource('contact-messages', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('/events/{event}/images', [EventImageController::class, 'store']);
        Route::delete('/event-images/{eventImage}', [EventImageController::class, 'destroy']);
        // Route::post('/events/{event}/images', [EventImageController::class, 'store']);
        // Route::delete('/event-images/{eventImage}', [EventImageController::class, 'destroy']);
    });
});