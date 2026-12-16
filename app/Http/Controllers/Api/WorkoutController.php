<?php

namespace App\Http\Controllers\Api;
use App\Models\Workout;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    public function index()
{
     return Workout::all(['id', 'title', 'description', 'price', 'image', 'video']);
}

public function store(Request $request)
{
   $workout = $request->user()->workouts()->create($request->all());

    return $workout;
    
}
public function update(Request $request, $id)
{
    $workout = Workout::find($id);

    $workout->update($request->all());

    return $workout;
}
public function destroy($id)
{
    $workout = Workout::findOrFail($id);

    $workout->delete();

    return response()->json([
        'message' => 'Workout deleted successfully'
    ]);
}

}
