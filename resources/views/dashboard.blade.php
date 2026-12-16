@extends('layouts.fitness')

@section('content')

<div class="dashboard-sections">

<div class="dashboard-card">
<h3>Workouts</h3>
<p>Manage your workout programmes.</p>
 <a href="{{ route('workouts.index') }}">View Workouts</a>
</div>

<div class="dashboard-sections">

<div class="dashboard-card">
<h3>Total Workouts</h3>

<h2>{{ $totalWorkouts }}</h2>

<p>Available workout programmes.</p>
</div>

<div class="dashboard-card">
<h3>Total Bookings</h3>

<h2>{{ $totalBookings }}</h2>

<p>All registered workout bookings.</p>
</div>

</div>

<div class="dashboard-card">
<h3>Bookings</h3>
<p>Manage your workout sessions.</p>
 <a href="{{ route('bookings.index') }}">View Bookings</a>
</div>

<div class="dashboard-card">
<h3>My Profile</h3>
<p>View and update your account information.</p>
<a href="{{ route('profile.edit') }}">Edit Profile</a>
</div>

<div class="dashboard-card">
<h3>Total Users</h3>
<h2>{{ $totalUsers }}</h2>
<p>Registered users in the system.</p>
</div>

</div>


@endsection