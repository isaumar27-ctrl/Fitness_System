
@extends('layouts.fitness')

@section('content')

    <h1>Edit Workout</h1>

<form action="{{ route('workouts.update', $workout->id) }}" method="POST" enctype="multipart/form-data">

 @csrf
@method('PUT')

<div>
<label>Title</label>
<input type="text" name="title" value="{{ old('title', $workout->title) }}">
@error('title')
<p>{{ $message }}</p>
@enderror
</div>

<div>
<label>Description</label>
<textarea name="description">{{ old('description', $workout->description) }}</textarea>
 @error('description')
<p>{{ $message }}</p>
@enderror
</div>

<div>
<label>Price</label>
<input type="number" name="price" step="0.01"  value="{{ old('price', $workout->price) }}">
@error('price')
<p>{{ $message }}</p>
@enderror
</div>

<div>
@if($workout->image)
<p>Current Image:</p>
<img src="{{ asset('storage/' . $workout->image) }}"alt="{{ $workout->title }}" width="200">
@endif
<p>Upload New Image:</p>
<input type="file" name="image" accept="image/*">
 @error('image')
<p>{{ $message }}</p>
 @enderror
 </div>

<div>
 <label>Video URL</label>
<input type="text" name="video_url"  value="{{ old('video_url', $workout->video_url) }}">
@error('video_url')
<p>{{ $message }}</p>
@enderror
 </div>

<button type="submit">Update Workout</button>

</form>

<a href="{{ route('workouts.index') }}">Back to Workouts</a>

@endsection