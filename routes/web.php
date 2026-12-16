<?php
use App\Models\Booking;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
->middleware(['auth', 'verified','admin'])->name('dashboard');

// Only admins can manage workouts
Route::middleware(['auth', 'admin'])->group(function () {

Route::resource('workouts', WorkoutController::class)->except(['index', 'show']);

});

// Clients and admins can view workouts
Route::resource('workouts', WorkoutController::class)->only(['index', 'show'])->middleware('auth');

Route::middleware('auth')->group(function () {

Route::resource('bookings', BookingController::class);

});


Route::middleware('auth')->group(function () {
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
