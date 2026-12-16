<?php

namespace App\Http\Controllers;
use App\Models\Workout;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
    if (auth()->user()->role == 'admin') {

    $bookings = Booking::all();

   } else {  

    $bookings = Booking::where('user_id', auth()->id())->get();

   }

    return view('bookings.index', compact('bookings'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $workouts = Workout::all();

    return view('bookings.create', compact('workouts'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
       $validated = $request->validate([

        'workout_id' => 'required|exists:workouts,id',

        'booking_date' => 'required|date',

    ]);

    $request->user()->bookings()->create($validated);

    return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');

    }

    /**
     * Admin can view any booking.and Client can view only their own booking.
     */
    public function show($id)
    {

  if (auth()->user()->role == 'admin') {

    $booking = Booking::findOrFail($id);

    } else {

    $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

    }

    return view('bookings.show', compact('booking'));

      }

    /**
     * Admin to edit any booking and Clients should not edit bookings.
     */
    public function edit($id)
    {

    if (auth()->user()->role != 'admin') {
    abort(403);
}

    $booking = Booking::findOrFail($id);

    $workouts = Workout::all();

    return view('bookings.edit', compact('booking', 'workouts'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->role != 'admin') {
             abort(403);
        }

        $validated = $request->validate([
        'workout_id' => 'required|exists:workouts,id',
        'booking_date' => 'required|date',
        'status' => 'required|in:pending,confirmed,cancelled',
    ]);

    $booking = Booking::findOrFail($id);

    $booking->update($validated);

    return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');

    }

    /**
     * Admin can delete any booking and Client can delete only their own booking.
     */
    public function destroy(Booking $booking)
    {

    if (auth()->user()->role == 'admin') {

        $booking = Booking::findOrFail($id);

    } else {

    $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

    }
    $booking->delete();

    return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    
    }
}
