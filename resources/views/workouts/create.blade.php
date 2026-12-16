
@extends('layouts.fitness')

@section('content')

<h1>Create New Workout</h1>

<form action="{{ route('workouts.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div>
<label>Title</label>
<input type="text" name="title" value="{{ old('title') }}">
@error('title')
 <p>{{ $message }}</p>
 @enderror
</div>

 <div>
<label>Description</label>
<textarea name="description">{{ old('description') }}</textarea>
    @error('description')
<p>{{ $message }}</p>
 @enderror
</div>

<div>
 <label>Price</label>
<input type="number" name="price" step="0.01" value="{{ old('price') }}">
 @error('price')
<p>{{ $message }}</p>
@enderror
 </div>

<div>
<label>Upload Workout Image,</label>
<input type="file" name="image" accept="image/*">
@error('image')
<p>{{ $message }}</p>
@enderror
</div>

<div>
<label>Upload Workout Video</label>
<input type="file" name="video" accept="video/*">

    @error('video')
        <p>{{ $message }}</p>
    @enderror
</div>

<div>
<label>YouTube Video URL (Optional)</label>
<input type="text" name="video_url" value="{{ old('video_url') }}">

    @error('video_url')
        <p>{{ $message }}</p>
    @enderror
</div>

<button type="submit">Save Workout</button>

</form>

<a href="{{ route('workouts.index') }}">Back to Workouts</a>

@endsection
