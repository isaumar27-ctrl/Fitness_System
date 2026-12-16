<?php

namespace App\Http\Controllers\Api;
use App\Models\Booking;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
{
    return Booking::all();
}

public function store(Request $request)
{
    $validated = $request->validate([
        'workout_id' => 'required|exists:workouts,id',
        'booking_date' => 'required|date',
    ]);

    $booking = $request->user()->bookings()->create($validated);

    return $booking;
}

public function update(Request $request, $id)
{
    //This ensures users can only update their own bookings.
   $booking = $request->user()->bookings()->findOrFail($id);

    $booking->update($request->all());

    return $booking;
}

public function destroy($id)
{
    $booking = request()->user()->bookings()->findOrFail($id);

    $booking->delete();

    return response()->json([
        'message' => 'Booking deleted successfully'
    ]);
}
}
