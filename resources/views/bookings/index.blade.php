@extends('layouts.fitness')

@section('content')

<div class="container">

    <h1>All Bookings</h1>

@if(session('success'))
    {{ session('success') }}
@endif

<table class="table">
<thead>
 <tr>
<th>Customer</th>
<th>Workout</th>
<th>Booking Date</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
@forelse($bookings as $booking)
<tr>
<td>{{ $booking->user->name }}</td>
<td>{{ $booking->workout->title }}</td>
<td>{{ $booking->booking_date }}</td>
<td>{{ $booking->status }}</td>
<td>
<a href="{{ route('bookings.show', $booking->id) }}">View</a>
<a href="{{ route('bookings.edit', $booking->id) }}">Edit</a>

<form action="{{ route('bookings.destroy', $booking->id) }}"method="POST">
@csrf
@method('DELETE')

<button type="submit">Delete</button>
</form>
</td>
</tr>
@empty
<tr>
<td colspan="5">No bookings found.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
@endsection