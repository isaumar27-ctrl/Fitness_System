<?php

namespace App\Http\Controllers;
use App\Models\Workout;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    $workouts = Workout::latest()->take(6)->get();

    return view('home.index', compact('workouts'));
}
}
