
@extends('layouts.fitness')

@section('content')

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif


<h1>My Workouts</h1>

<a href="{{ route('workouts.create') }}">Add New Workout</a>

@if(session('success'))

<p>{{ session('success') }}</p>
@endif

@foreach($workouts as $workout)

<div>
<h2>{{ $workout->title }}</h2>

<p>{{ $workout->description }}</p>

<p>Price: {{ $workout->price }}</p>

<a href="{{ route('workouts.show', $workout->id) }}"> View </a>

<a href="{{ route('workouts.edit', $workout->id) }}"> Edit </a>

<form action="{{ route('workouts.destroy', $workout->id) }}" method="POST">
@csrf
@method('DELETE')

 <button type="submit">Delete</button>

</form>
</div>

 <hr>

 @endforeach

 {{ $workouts->links() }}

@endsection