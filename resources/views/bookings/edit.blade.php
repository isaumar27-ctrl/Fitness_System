@extends('layouts.fitness')

@section('content')

<div class="container">
    
<h1>Edit Booking</h1>

<form action="{{ route('bookings.update', $booking->id) }}" method="POST">
@csrf
@method('PUT')

 <div class="mb-3">
<label for="workout_id">Select Workout</label>

<select name="workout_id" id="workout_id" class="form-control">
@foreach($workouts as $workout)
<option value="{{ $workout->id }}"
{{ old('workout_id', $booking->workout_id) == $workout->id ? 'selected' : '' }}>
{{ $workout->title }}
</option>
@endforeach
</select>

@error('workout_id')
<div class="text-danger">{{ $message }}</div>
 @enderror
 </div>

<div class="mb-3">
<label for="booking_date">Booking Date</label>

<input type="date" name="booking_date"id="booking_date"class="form-control"
value="{{ old('booking_date', $booking->booking_date) }}">

@error('booking_date')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

<div class="mb-3">
<label for="status">Booking Status</label>

<select name="status" id="status" class="form-control">
<option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
<option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
<option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
</select>

@error('status')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>

<button type="submit" class="btn btn-primary">Update Booking</button>
</form>
</div>
@endsection