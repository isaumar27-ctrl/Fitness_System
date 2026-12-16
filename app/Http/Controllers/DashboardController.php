<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Booking;
use App\Models\Workout;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $totalWorkouts = Workout::count();

      $totalBookings = Booking::count();
      $totalUsers = User::count();

    return view('dashboard', compact('totalWorkouts','totalBookings','totalUsers'));
}
}
