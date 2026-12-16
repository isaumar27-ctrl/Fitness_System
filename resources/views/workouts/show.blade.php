
@extends('layouts.fitness')

@section('content')


    <h1>Workout Details</h1>

    <h2>{{ $workout->title }}</h2>

    <p>
        <strong>Description:</strong>
        {{ $workout->description }}
    </p>

    <p>
        <strong>Price:</strong>
        {{ $workout->price }}
    </p>

@if($workout->image)
<div>
<strong>Workout Image:</strong>

<img src="{{ asset('storage/' . $workout->image) }}"alt="{{ $workout->title }}" width="300">
</div>
@endif 

    <p>
        <strong>Video URL:</strong>
        {{ $workout->video_url }}
    </p>

    <a href="{{ route('workouts.index') }}">Back to Workouts</a>

    <a href="{{ route('workouts.edit', $workout->id) }}">Edit Workout</a>

@endsection