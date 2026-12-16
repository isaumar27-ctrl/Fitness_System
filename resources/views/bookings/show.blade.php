@extends('layouts.fitness')

@section('content')
<div class="container">
    <h1>Booking Details</h1>

    <p><strong>Customer:</strong> {{ $booking->user->name }}</p>

    <p><strong>Workout:</strong> {{ $booking->workout->title }}</p>

    <p><strong>Booking Date:</strong> {{ $booking->booking_date }}</p>

    <p><strong>Status:</strong> {{ $booking->status }}</p>

    <a href="{{ route('bookings.index') }}" class="btn btn-secondary"> Back to Bookings</a>

    <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-primary">Edit Booking</a>
</div>

@endsection