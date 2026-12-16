@extends('layouts.fitness')

@section('content')

<div class="container">
<h1>Book a Workout</h1>

<form action="{{ route('bookings.store') }}" method="POST">
@csrf

<div class="mb-3">

<label for="workout_id">Select Workout</label>

<select name="workout_id" id="workout_id" class="form-control" required>

<option value="">Choose a workout</option>

 @foreach($workouts as $workout)

<option value="{{ $workout->id }}">{{ $workout->title }}</option>
@endforeach
</select>

@error('workout_id')
<div class="text-danger">{{ $message }}</div>
 @enderror
</div>

<div class="mb-3">
<label for="booking_date">Booking Date</label>

<input type="date" name="booking_date"id="booking_date"class="form-control"
value="{{ old('booking_date') }}" required>

@error('booking_date')
<div class="text-danger">{{ $message }}</div>
 @enderror
</div>

<button type="submit" class="btn btn-primary"> Submit Booking</button>
    </form>
</div>
@endsection