<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\WorkoutController;
use Illuminate\Http\Request;
use App\Models\Workout;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/workouts', [WorkoutController::class, 'index'])->middleware('auth:sanctum');

Route::post('/workouts', [WorkoutController::class, 'store'])->middleware('auth:sanctum');

Route::put('/workouts/{id}', [WorkoutController::class, 'update'])->middleware('auth:sanctum');

Route::delete('/workouts/{id}', [WorkoutController::class, 'destroy'])->middleware('auth:sanctum');


Route::get('/bookings', [BookingController::class, 'index']);

Route::post('/bookings', [BookingController::class, 'store'])->middleware('auth:sanctum');

Route::put('/bookings/{id}', [BookingController::class, 'update']) ->middleware('auth:sanctum');

Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);