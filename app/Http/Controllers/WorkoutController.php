<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\Workout;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

     $workouts = Workout::latest()->paginate(5);

    return view('workouts.index', compact('workouts'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
    return view('workouts.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'video_url' => 'nullable|string',
        'video' => 'nullable|file|mimes:mp4,mov,avi,webm|max:51200',
    ]);

   if ($request->hasFile('image')) {
    $validated['image'] = $request->file('image')->store('workouts', 'public');
}

if ($request->hasFile('video')) {
    $validated['video'] = $request->file('video')->store('videos', 'public');
}

  $request->user()->workouts()->create($validated);

    return redirect()->route('workouts.index') ->with('success', 'Workout created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

    $workout = Workout::findOrFail($id);

    return view('workouts.show', compact('workout'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

    $workout = Workout::findOrFail($id);

    return view('workouts.edit', compact('workout'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'video_url' => 'nullable|string',
        'video' => 'nullable|file|mimes:mp4,mov,avi,webm|max:51200',
    ]);

    $workout = Workout::findOrFail($id);

   if ($request->hasFile('image')) {
    $validated['image'] = $request->file('image')->store('workouts', 'public');
}

if ($request->hasFile('video')) {
    $validated['video'] = $request->file('video')->store('videos', 'public');
}

 $workout->update($validated);

 return redirect()->route('workouts.index') ->with('success', 'Workout updated successfully.');

 }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $workout = Workout::findOrFail($id);

         if ($workout->image) {
        Storage::disk('public')->delete($workout->image);
    }

    if ($workout->video) {
        Storage::disk('public')->delete($workout->video);
    }

        $workout -> delete();

        return redirect()->route('workouts.index')->with('success', 'Workout deleted successfully.');
    } 
}
